<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Exam;
use App\Models\TeacherSubjectAssignment;

/**
 * Read-only: which exams apply to this teacher's own class / learning-area
 * assignments, and when marks can be entered. No entry form until Stage 4.
 */
class ExamsController extends Controller
{
    public function index()
    {
        $teacher = auth()->user()->teacher;
        $currentYear = AcademicYear::current();

        $items = collect();

        if ($teacher) {
            $assignments = TeacherSubjectAssignment::with(['subject', 'schoolClass', 'stream'])
                ->where('teacher_id', $teacher->id)
                ->when($currentYear, fn ($q) => $q->where('academic_year_id', $currentYear->id))
                ->get();

            if ($assignments->isNotEmpty()) {
                $exams = Exam::with(['assessmentType', 'term', 'classes', 'subjects'])
                    ->whereIn('academic_year_id', $assignments->pluck('academic_year_id')->unique())
                    ->where('status', '!=', Exam::STATUS_DRAFT)
                    ->orderByDesc('marks_open_date')
                    ->orderByDesc('id')
                    ->get();

                foreach ($exams as $exam) {
                    $matches = $assignments->filter(function ($a) use ($exam) {
                        return (int) $a->academic_year_id === (int) $exam->academic_year_id
                            && ($a->term_id === null || (int) $a->term_id === (int) $exam->term_id)
                            && $exam->includesSubject((int) $a->class_id, (int) $a->subject_id)
                            && $exam->includesClassStream((int) $a->class_id, $a->stream_id ? (int) $a->stream_id : null);
                    });

                    if ($matches->isEmpty()) {
                        continue;
                    }

                    $items->push([
                        'exam' => $exam,
                        'rows' => $matches->map(function ($a) use ($exam) {
                            $examSubject = $exam->subjects
                                ->first(fn ($s) => (int) $s->class_id === (int) $a->class_id && (int) $s->subject_id === (int) $a->subject_id);

                            return [
                                'class_id' => $a->class_id,
                                'subject_id' => $a->subject_id,
                                'stream_id' => $a->stream_id,
                                'class_stream' => $a->classStreamLabel(),
                                'subject' => $a->subject?->name,
                                'max_marks' => $examSubject?->effectiveMaxMarks(),
                            ];
                        })->values(),
                    ]);
                }
            }
        }

        return view('teacher.exams', compact('items', 'currentYear', 'teacher'));
    }
}
