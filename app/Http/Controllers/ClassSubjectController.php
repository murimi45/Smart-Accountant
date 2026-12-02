<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Classes;
use App\Models\ClassSubject;
use App\Models\Stream;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ClassSubjectController extends Controller
{
    public function index(Request $request)
    {
        $years = AcademicYear::orderByDesc('start_date')->get();
        $selectedYearId = (int) ($request->get('academic_year_id') ?: AcademicYear::current()?->id ?: $years->first()?->id);
        $selectedClassId = $request->get('class_id');

        $classes = Classes::orderBy('order')->orderBy('name')->get();
        $subjects = Subject::active()->orderBy('sort_order')->orderBy('name')->get();
        $streams = Stream::with('class')->orderBy('name')->get();

        $allocations = ClassSubject::with(['subject', 'schoolClass', 'stream', 'academicYear'])
            ->when($selectedYearId, fn ($q) => $q->where('academic_year_id', $selectedYearId))
            ->when($selectedClassId, fn ($q) => $q->where('class_id', $selectedClassId))
            ->orderBy('class_id')
            ->get();

        return view('academic.subjects.allocations', compact(
            'years',
            'selectedYearId',
            'selectedClassId',
            'classes',
            'subjects',
            'streams',
            'allocations'
        ));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $this->assertOpenYear($data['academic_year_id']);
        $this->assertStreamBelongsToClass($data);
        $this->assertUniqueAllocation($data);

        $subject = Subject::findOrFail($data['subject_id']);

        ClassSubject::create([
            'school_id' => auth()->user()->school_id,
            'academic_year_id' => $data['academic_year_id'],
            'class_id' => $data['class_id'],
            'stream_id' => ! empty($data['stream_id']) ? $data['stream_id'] : null,
            'subject_id' => $data['subject_id'],
            'is_compulsory' => $request->boolean('is_compulsory', $subject->is_compulsory),
            'max_marks' => $data['max_marks'] ?? null,
        ]);

        return redirect()
            ->route('class-subjects.index', [
                'academic_year_id' => $data['academic_year_id'],
                'class_id' => $data['class_id'],
            ])
            ->with('success', 'Learning area allocated to class successfully.');
    }

    public function edit(ClassSubject $classSubject)
    {
        $years = AcademicYear::orderByDesc('start_date')->get();
        $classes = Classes::orderBy('order')->orderBy('name')->get();
        $subjects = Subject::active()->orderBy('sort_order')->orderBy('name')->get();
        // Include current subject even if inactive
        if ($classSubject->subject && $subjects->where('id', $classSubject->subject_id)->isEmpty()) {
            $subjects->prepend($classSubject->subject);
        }
        $streams = Stream::with('class')->orderBy('name')->get();

        return view('academic.subjects.allocation-edit', compact(
            'classSubject',
            'years',
            'classes',
            'subjects',
            'streams'
        ));
    }

    public function update(Request $request, ClassSubject $classSubject)
    {
        $data = $this->validated($request);
        $this->assertOpenYear($data['academic_year_id']);
        $this->assertStreamBelongsToClass($data);
        $this->assertUniqueAllocation($data, $classSubject->id);

        $subject = Subject::findOrFail($data['subject_id']);

        $classSubject->update([
            'academic_year_id' => $data['academic_year_id'],
            'class_id' => $data['class_id'],
            'stream_id' => ! empty($data['stream_id']) ? $data['stream_id'] : null,
            'subject_id' => $data['subject_id'],
            'is_compulsory' => $request->boolean('is_compulsory', $subject->is_compulsory),
            'max_marks' => $data['max_marks'] ?? null,
        ]);

        return redirect()
            ->route('class-subjects.index', [
                'academic_year_id' => $data['academic_year_id'],
                'class_id' => $data['class_id'],
            ])
            ->with('success', 'Class allocation updated successfully.');
    }

    public function destroy(ClassSubject $classSubject)
    {
        $yearId = $classSubject->academic_year_id;
        $classId = $classSubject->class_id;
        $classSubject->delete();

        return redirect()
            ->route('class-subjects.index', [
                'academic_year_id' => $yearId,
                'class_id' => $classId,
            ])
            ->with('success', 'Class allocation removed.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'academic_year_id' => 'required|exists:academic_years,id',
            'class_id' => 'required|exists:classes,id',
            'stream_id' => 'nullable|exists:streams,id',
            'subject_id' => 'required|exists:subjects,id',
            'is_compulsory' => 'sometimes|boolean',
            'max_marks' => 'nullable|numeric|min:1|max:9999',
        ]);
    }

    private function assertOpenYear(int $yearId): void
    {
        $year = AcademicYear::findOrFail($yearId);
        if ($year->isClosed()) {
            throw ValidationException::withMessages([
                'academic_year_id' => 'Cannot change allocations on a closed academic year.',
            ]);
        }
    }

    private function assertStreamBelongsToClass(array $data): void
    {
        if (empty($data['stream_id'])) {
            return;
        }

        $stream = Stream::findOrFail($data['stream_id']);
        if ((int) $stream->class_id !== (int) $data['class_id']) {
            throw ValidationException::withMessages([
                'stream_id' => 'Selected stream does not belong to the chosen class.',
            ]);
        }
    }

    private function assertUniqueAllocation(array $data, ?int $ignoreId = null): void
    {
        $duplicate = ClassSubject::where('academic_year_id', $data['academic_year_id'])
            ->where('class_id', $data['class_id'])
            ->where('subject_id', $data['subject_id'])
            ->when(
                ! empty($data['stream_id']),
                fn ($q) => $q->where('stream_id', $data['stream_id']),
                fn ($q) => $q->whereNull('stream_id')
            )
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists();

        if ($duplicate) {
            throw ValidationException::withMessages([
                'subject_id' => 'This learning area is already allocated to that class/stream for the selected year.',
            ]);
        }
    }
}
