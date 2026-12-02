<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Classes;
use App\Models\ClassSubject;
use App\Models\Stream;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\TeacherSubjectAssignment;
use App\Models\Term;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class TeacherSubjectAssignmentController extends Controller
{
    public function index(Request $request)
    {
        $years = AcademicYear::orderByDesc('start_date')->get();
        $selectedYearId = (int) ($request->get('academic_year_id') ?: AcademicYear::current()?->id ?: $years->first()?->id);

        $assignments = TeacherSubjectAssignment::with(['teacher', 'subject', 'schoolClass', 'stream', 'term', 'academicYear'])
            ->when($selectedYearId, fn ($q) => $q->where('academic_year_id', $selectedYearId))
            ->when($request->filled('teacher_id'), fn ($q) => $q->where('teacher_id', $request->teacher_id))
            ->when($request->filled('class_id'), fn ($q) => $q->where('class_id', $request->class_id))
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        $teachers = Teacher::active()->orderBy('full_name')->get();
        $classes = Classes::orderBy('order')->orderBy('name')->get();
        $subjects = Subject::active()->orderBy('sort_order')->orderBy('name')->get();
        $streams = Stream::with('class')->orderBy('name')->get();
        $terms = Term::when($selectedYearId, fn ($q) => $q->where('academic_year_id', $selectedYearId))
            ->orderBy('term_number')
            ->get();

        return view('academic.subjects.teacher-assignments', compact(
            'years',
            'selectedYearId',
            'assignments',
            'teachers',
            'classes',
            'subjects',
            'streams',
            'terms'
        ));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $this->assertAssignable($data);
        $this->assertUniqueAssignment($data);

        TeacherSubjectAssignment::create([
            'school_id' => auth()->user()->school_id,
            'academic_year_id' => $data['academic_year_id'],
            'term_id' => ! empty($data['term_id']) ? $data['term_id'] : null,
            'teacher_id' => $data['teacher_id'],
            'subject_id' => $data['subject_id'],
            'class_id' => $data['class_id'],
            'stream_id' => ! empty($data['stream_id']) ? $data['stream_id'] : null,
        ]);

        return redirect()
            ->route('teacher-assignments.index', ['academic_year_id' => $data['academic_year_id']])
            ->with('success', 'Teacher assigned successfully.');
    }

    public function edit(TeacherSubjectAssignment $teacherAssignment)
    {
        $years = AcademicYear::orderByDesc('start_date')->get();
        $teachers = Teacher::active()->orderBy('full_name')->get();
        if ($teacherAssignment->teacher && $teachers->where('id', $teacherAssignment->teacher_id)->isEmpty()) {
            $teachers->prepend($teacherAssignment->teacher);
        }
        $classes = Classes::orderBy('order')->orderBy('name')->get();
        $subjects = Subject::active()->orderBy('sort_order')->orderBy('name')->get();
        if ($teacherAssignment->subject && $subjects->where('id', $teacherAssignment->subject_id)->isEmpty()) {
            $subjects->prepend($teacherAssignment->subject);
        }
        $streams = Stream::with('class')->orderBy('name')->get();
        $terms = Term::where('academic_year_id', $teacherAssignment->academic_year_id)
            ->orderBy('term_number')
            ->get();

        return view('academic.subjects.teacher-assignment-edit', compact(
            'teacherAssignment',
            'years',
            'teachers',
            'classes',
            'subjects',
            'streams',
            'terms'
        ));
    }

    public function update(Request $request, TeacherSubjectAssignment $teacherAssignment)
    {
        $data = $this->validated($request);
        $this->assertAssignable($data);
        $this->assertUniqueAssignment($data, $teacherAssignment->id);

        $teacherAssignment->update([
            'academic_year_id' => $data['academic_year_id'],
            'term_id' => ! empty($data['term_id']) ? $data['term_id'] : null,
            'teacher_id' => $data['teacher_id'],
            'subject_id' => $data['subject_id'],
            'class_id' => $data['class_id'],
            'stream_id' => ! empty($data['stream_id']) ? $data['stream_id'] : null,
        ]);

        return redirect()
            ->route('teacher-assignments.index', ['academic_year_id' => $data['academic_year_id']])
            ->with('success', 'Teacher assignment updated successfully.');
    }

    public function destroy(TeacherSubjectAssignment $teacherAssignment)
    {
        $yearId = $teacherAssignment->academic_year_id;
        $teacherAssignment->delete();

        return redirect()
            ->route('teacher-assignments.index', ['academic_year_id' => $yearId])
            ->with('success', 'Teacher assignment removed.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'academic_year_id' => 'required|exists:academic_years,id',
            'term_id' => 'nullable|exists:terms,id',
            'teacher_id' => 'required|exists:teachers,id',
            'subject_id' => 'required|exists:subjects,id',
            'class_id' => 'required|exists:classes,id',
            'stream_id' => 'nullable|exists:streams,id',
        ]);
    }

    private function assertAssignable(array $data): void
    {
        $year = AcademicYear::findOrFail($data['academic_year_id']);
        if ($year->isClosed()) {
            throw ValidationException::withMessages([
                'academic_year_id' => 'Cannot assign teachers on a closed academic year.',
            ]);
        }

        if (! empty($data['term_id'])) {
            $term = Term::findOrFail($data['term_id']);
            if ((int) $term->academic_year_id !== (int) $data['academic_year_id']) {
                throw ValidationException::withMessages([
                    'term_id' => 'Selected term does not belong to the academic year.',
                ]);
            }
        }

        if (! empty($data['stream_id'])) {
            $stream = Stream::findOrFail($data['stream_id']);
            if ((int) $stream->class_id !== (int) $data['class_id']) {
                throw ValidationException::withMessages([
                    'stream_id' => 'Selected stream does not belong to the chosen class.',
                ]);
            }
        }

        $allocated = ClassSubject::where('academic_year_id', $data['academic_year_id'])
            ->where('class_id', $data['class_id'])
            ->where('subject_id', $data['subject_id'])
            ->where(function ($q) use ($data) {
                $q->whereNull('stream_id');
                if (! empty($data['stream_id'])) {
                    $q->orWhere('stream_id', $data['stream_id']);
                }
            })
            ->exists();

        if (! $allocated) {
            throw ValidationException::withMessages([
                'subject_id' => 'Allocate this learning area to the class first before assigning a teacher.',
            ]);
        }
    }

    private function assertUniqueAssignment(array $data, ?int $ignoreId = null): void
    {
        $duplicate = TeacherSubjectAssignment::where('academic_year_id', $data['academic_year_id'])
            ->where('teacher_id', $data['teacher_id'])
            ->where('subject_id', $data['subject_id'])
            ->where('class_id', $data['class_id'])
            ->when(
                ! empty($data['term_id']),
                fn ($q) => $q->where('term_id', $data['term_id']),
                fn ($q) => $q->whereNull('term_id')
            )
            ->when(
                ! empty($data['stream_id']),
                fn ($q) => $q->where('stream_id', $data['stream_id']),
                fn ($q) => $q->whereNull('stream_id')
            )
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists();

        if ($duplicate) {
            throw ValidationException::withMessages([
                'teacher_id' => 'This teacher is already assigned to that class, stream and learning area.',
            ]);
        }
    }
}
