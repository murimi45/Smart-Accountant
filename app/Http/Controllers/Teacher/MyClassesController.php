<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\ClassTeacher;
use App\Models\TeacherSubjectAssignment;

class MyClassesController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $teacher = $user->teacher;
        $currentYear = AcademicYear::current();

        $assignments = collect();
        $classTeacherPosts = collect();

        if ($teacher) {
            $assignments = TeacherSubjectAssignment::with(['subject', 'schoolClass', 'stream', 'term', 'academicYear'])
                ->where('teacher_id', $teacher->id)
                ->when($currentYear, fn ($q) => $q->where('academic_year_id', $currentYear->id))
                ->orderBy('class_id')
                ->get();

            $classTeacherPosts = ClassTeacher::with(['schoolClass', 'stream', 'academicYear'])
                ->where('teacher_id', $teacher->id)
                ->when($currentYear, fn ($q) => $q->where('academic_year_id', $currentYear->id))
                ->orderBy('class_id')
                ->get();
        }

        return view('teacher.my-classes', compact('assignments', 'classTeacherPosts', 'currentYear', 'teacher'));
    }
}
