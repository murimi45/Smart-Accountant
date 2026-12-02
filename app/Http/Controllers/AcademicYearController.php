<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AcademicYearController extends Controller
{
    public function index()
    {
        $years = AcademicYear::withCount('terms')
            ->orderByDesc('start_date')
            ->get();

        return view('academic_years.index', compact('years'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:academic_years,name,NULL,id,school_id,'.Auth::user()->school_id,
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'is_current' => 'nullable|boolean',
        ]);

        $year = AcademicYear::create([
            'school_id' => Auth::user()->school_id,
            'name' => $request->name,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'is_current' => false,
            'status' => AcademicYear::STATUS_PLANNED,
        ]);

        if ($request->boolean('is_current')) {
            $year->activate();
        }

        return redirect()->route('academic-years.index')
            ->with('success', 'Academic year created successfully.');
    }

    public function update(Request $request, AcademicYear $academicYear)
    {
        $this->authorizeSchool($academicYear);

        if ($academicYear->isClosed()) {
            return redirect()->route('academic-years.index')
                ->with('error', 'Closed academic years cannot be edited. Re-open is not available — create a new year instead.');
        }

        $request->validate([
            'name' => 'required|string|max:255|unique:academic_years,name,'.$academicYear->id.',id,school_id,'.Auth::user()->school_id,
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'is_current' => 'nullable|boolean',
        ]);

        $academicYear->update([
            'name' => $request->name,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
        ]);

        if ($request->boolean('is_current')) {
            $academicYear->activate();
        } elseif ($academicYear->is_current && ! $request->boolean('is_current')) {
            // Unchecking current without closing → mark planned
            $academicYear->update([
                'is_current' => false,
                'status' => AcademicYear::STATUS_PLANNED,
            ]);
        }

        return redirect()->route('academic-years.index')
            ->with('success', 'Academic year updated successfully.');
    }

    public function activate(AcademicYear $academicYear)
    {
        $this->authorizeSchool($academicYear);

        if ($academicYear->isClosed()) {
            return redirect()->route('academic-years.index')
                ->with('error', 'A closed academic year cannot be activated.');
        }

        $academicYear->activate();

        return redirect()->route('academic-years.index')
            ->with('success', $academicYear->name.' is now the active academic year.');
    }

    public function close(AcademicYear $academicYear)
    {
        $this->authorizeSchool($academicYear);

        if ($academicYear->isClosed()) {
            return redirect()->route('academic-years.index')
                ->with('error', 'This academic year is already closed.');
        }

        $academicYear->close();

        return redirect()->route('academic-years.index')
            ->with('success', $academicYear->name.' has been closed. Historical records are preserved.');
    }

    public function destroy(AcademicYear $academicYear)
    {
        $this->authorizeSchool($academicYear);

        if ($academicYear->is_current || $academicYear->status === AcademicYear::STATUS_ACTIVE) {
            return redirect()->route('academic-years.index')
                ->with('error', 'Cannot delete the active academic year. Close it first or activate another year.');
        }

        if ($academicYear->terms()->exists()) {
            return redirect()->route('academic-years.index')
                ->with('error', 'Cannot delete an academic year that has terms. Delete or reassign terms first.');
        }

        if ($academicYear->hasEnrollments()) {
            return redirect()->route('academic-years.index')
                ->with('error', 'Cannot delete an academic year that has learner enrollments.');
        }

        $academicYear->delete();

        return redirect()->route('academic-years.index')
            ->with('success', 'Academic year deleted successfully.');
    }

    private function authorizeSchool(AcademicYear $academicYear): void
    {
        if ($academicYear->school_id !== Auth::user()->school_id) {
            abort(403, 'Unauthorized action.');
        }
    }
}
