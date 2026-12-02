<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Term;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $teacher = $user->teacher;
        $currentYear = AcademicYear::current();
        $currentTerm = Term::current();

        return view('teacher.dashboard', compact('teacher', 'currentYear', 'currentTerm'));
    }
}
