<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Classes;
use App\Models\ClassTeacher;
use App\Models\Stream;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ClassTeacherController extends Controller
{
    public function index(Request $request)
    {
        $years = AcademicYear::orderByDesc('start_date')->get();
        $selectedYearId = (int) ($request->get('academic_year_id') ?: AcademicYear::current()?->id ?: $years->first()?->id);

        $posts = ClassTeacher::with(['teacher', 'schoolClass', 'stream', 'academicYear'])
            ->when($selectedYearId, fn ($q) => $q->where('academic_year_id', $selectedYearId))
            ->orderBy('class_id')
            ->get();

        $teachers = Teacher::active()->orderBy('full_name')->get();
        $classes = Classes::orderBy('order')->orderBy('name')->get();
        $streams = Stream::with('class')->orderBy('name')->get();

        return view('academic.subjects.class-teachers', compact(
            'years',
            'selectedYearId',
            'posts',
            'teachers',
            'classes',
            'streams'
        ));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $this->assertOpenYear($data['academic_year_id']);
        $this->assertStreamBelongsToClass($data);

        $existing = ClassTeacher::where('academic_year_id', $data['academic_year_id'])
            ->where('class_id', $data['class_id'])
            ->when(
                ! empty($data['stream_id']),
                fn ($q) => $q->where('stream_id', $data['stream_id']),
                fn ($q) => $q->whereNull('stream_id')
            )
            ->first();

        if ($existing) {
            $existing->update(['teacher_id' => $data['teacher_id']]);

            return redirect()
                ->route('class-teachers.index', ['academic_year_id' => $data['academic_year_id']])
                ->with('success', 'Class teacher updated successfully.');
        }

        ClassTeacher::create([
            'school_id' => auth()->user()->school_id,
            'academic_year_id' => $data['academic_year_id'],
            'class_id' => $data['class_id'],
            'stream_id' => ! empty($data['stream_id']) ? $data['stream_id'] : null,
            'teacher_id' => $data['teacher_id'],
        ]);

        return redirect()
            ->route('class-teachers.index', ['academic_year_id' => $data['academic_year_id']])
            ->with('success', 'Class teacher assigned successfully.');
    }

    public function edit(ClassTeacher $classTeacher)
    {
        $years = AcademicYear::orderByDesc('start_date')->get();
        $teachers = Teacher::active()->orderBy('full_name')->get();
        if ($classTeacher->teacher && $teachers->where('id', $classTeacher->teacher_id)->isEmpty()) {
            $teachers->prepend($classTeacher->teacher);
        }
        $classes = Classes::orderBy('order')->orderBy('name')->get();
        $streams = Stream::with('class')->orderBy('name')->get();

        return view('academic.subjects.class-teacher-edit', compact(
            'classTeacher',
            'years',
            'teachers',
            'classes',
            'streams'
        ));
    }

    public function update(Request $request, ClassTeacher $classTeacher)
    {
        $data = $this->validated($request);
        $this->assertOpenYear($data['academic_year_id']);
        $this->assertStreamBelongsToClass($data);

        $conflict = ClassTeacher::where('academic_year_id', $data['academic_year_id'])
            ->where('class_id', $data['class_id'])
            ->when(
                ! empty($data['stream_id']),
                fn ($q) => $q->where('stream_id', $data['stream_id']),
                fn ($q) => $q->whereNull('stream_id')
            )
            ->where('id', '!=', $classTeacher->id)
            ->exists();

        if ($conflict) {
            throw ValidationException::withMessages([
                'class_id' => 'Another class teacher is already assigned to that class/stream for this year.',
            ]);
        }

        $classTeacher->update([
            'academic_year_id' => $data['academic_year_id'],
            'class_id' => $data['class_id'],
            'stream_id' => ! empty($data['stream_id']) ? $data['stream_id'] : null,
            'teacher_id' => $data['teacher_id'],
        ]);

        return redirect()
            ->route('class-teachers.index', ['academic_year_id' => $data['academic_year_id']])
            ->with('success', 'Class teacher updated successfully.');
    }

    public function destroy(ClassTeacher $classTeacher)
    {
        $yearId = $classTeacher->academic_year_id;
        $classTeacher->delete();

        return redirect()
            ->route('class-teachers.index', ['academic_year_id' => $yearId])
            ->with('success', 'Class teacher assignment removed.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'academic_year_id' => 'required|exists:academic_years,id',
            'class_id' => 'required|exists:classes,id',
            'stream_id' => 'nullable|exists:streams,id',
            'teacher_id' => 'required|exists:teachers,id',
        ]);
    }

    private function assertOpenYear(int $yearId): void
    {
        $year = AcademicYear::findOrFail($yearId);
        if ($year->isClosed()) {
            throw ValidationException::withMessages([
                'academic_year_id' => 'Cannot assign class teachers on a closed academic year.',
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
}
