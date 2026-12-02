<?php

namespace App\Http\Controllers;

use App\Models\ClassSubject;
use App\Models\Exam;
use App\Models\ExamClass;
use App\Models\ExamSubject;
use App\Models\Stream;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Which classes / streams sit an exam, which learning areas are examined for each,
 * and the max marks for each. Learning areas can only come from Stage 2 allocations.
 */
class ExamConfigurationController extends Controller
{
    public function update(Request $request, Exam $exam)
    {
        if (! $exam->canEditStructure()) {
            throw ValidationException::withMessages([
                'workflow' => $exam->hasMarks()
                    ? 'Marks already exist for this exam, so its structure is locked.'
                    : 'The classes and learning areas of a closed, published or locked exam cannot be changed.',
            ]);
        }

        $data = $request->validate([
            'classes' => 'nullable|array',
            'classes.*' => 'integer|exists:classes,id',
            'streams' => 'nullable|array',
            'streams.*' => 'nullable|array',
            'streams.*.*' => 'integer|exists:streams,id',
            'subjects' => 'nullable|array',
            'subjects.*' => 'nullable|array',
            'subjects.*.*' => 'integer|exists:subjects,id',
            'max_marks' => 'nullable|array',
            'max_marks.*' => 'nullable|array',
            'max_marks.*.*' => 'nullable|numeric|min:1|max:9999',
        ]);

        $classIds = collect($data['classes'] ?? [])->map(fn ($v) => (int) $v)->unique()->values();

        // Allocations for this exam's year, keyed class => [subject ids]
        $allocated = ClassSubject::where('academic_year_id', $exam->academic_year_id)
            ->whereIn('class_id', $classIds)
            ->get()
            ->groupBy('class_id')
            ->map(fn ($rows) => $rows->pluck('subject_id')->map(fn ($v) => (int) $v)->unique()->all());

        $rows = [];

        foreach ($classIds as $classId) {
            if (! isset($allocated[$classId])) {
                throw ValidationException::withMessages([
                    'classes' => 'A selected class has no learning areas allocated for this academic year. Allocate them first under Subjects & Class Allocation.',
                ]);
            }

            $subjectIds = collect($data['subjects'][$classId] ?? [])->map(fn ($v) => (int) $v)->unique()->values();

            if ($subjectIds->isEmpty()) {
                throw ValidationException::withMessages([
                    'subjects' => 'Choose at least one learning area for every class that sits this exam.',
                ]);
            }

            foreach ($subjectIds as $subjectId) {
                if (! in_array($subjectId, $allocated[$classId], true)) {
                    throw ValidationException::withMessages([
                        'subjects' => 'A learning area was selected that is not allocated to that class for this academic year.',
                    ]);
                }
            }

            $streamIds = collect($data['streams'][$classId] ?? [])->map(fn ($v) => (int) $v)->unique()->values();

            if ($streamIds->isNotEmpty()) {
                $valid = Stream::where('class_id', $classId)->whereIn('id', $streamIds)->count();
                if ($valid !== $streamIds->count()) {
                    throw ValidationException::withMessages([
                        'streams' => 'A selected stream does not belong to its class.',
                    ]);
                }
            }

            $rows[$classId] = [
                'subjects' => $subjectIds,
                'streams' => $streamIds,
            ];
        }

        DB::transaction(function () use ($exam, $rows, $data) {
            $exam->classes()->delete();
            $exam->subjects()->delete();

            foreach ($rows as $classId => $row) {
                if ($row['streams']->isEmpty()) {
                    ExamClass::create(['exam_id' => $exam->id, 'class_id' => $classId, 'stream_id' => null]);
                } else {
                    foreach ($row['streams'] as $streamId) {
                        ExamClass::create(['exam_id' => $exam->id, 'class_id' => $classId, 'stream_id' => $streamId]);
                    }
                }

                foreach ($row['subjects'] as $subjectId) {
                    $override = $data['max_marks'][$classId][$subjectId] ?? null;

                    ExamSubject::create([
                        'exam_id' => $exam->id,
                        'class_id' => $classId,
                        'subject_id' => $subjectId,
                        'max_marks' => ($override === null || $override === '') ? null : $override,
                    ]);
                }
            }

            // Once open, keep max marks frozen even for newly added learning areas.
            if (! $exam->isDraft()) {
                $exam->snapshotMaxMarks();
            }

            activity()
                ->performedOn($exam)
                ->causedBy(auth()->user())
                ->withProperties(['classes' => array_keys($rows)])
                ->log("Exam configuration updated: {$exam->name}");
        });

        return redirect()
            ->route('exams.show', $exam)
            ->with('success', 'Exam classes and learning areas saved.');
    }
}
