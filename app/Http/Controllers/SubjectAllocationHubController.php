<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\ClassSubject;
use App\Models\ClassTeacher;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\TeacherSubjectAssignment;

class SubjectAllocationHubController extends Controller
{
    public function index()
    {
        $currentYear = AcademicYear::current();

        $stats = [
            'subjects' => Subject::active()->count(),
            'allocations' => $currentYear
                ? ClassSubject::where('academic_year_id', $currentYear->id)->count()
                : 0,
            'teacher_assignments' => $currentYear
                ? TeacherSubjectAssignment::where('academic_year_id', $currentYear->id)->count()
                : 0,
            'class_teachers' => $currentYear
                ? ClassTeacher::where('academic_year_id', $currentYear->id)->count()
                : 0,
            'teachers' => Teacher::active()->count(),
        ];

        return view('academic.subjects.hub', compact('currentYear', 'stats'));
    }
}
