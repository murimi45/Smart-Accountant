<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Term;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class TermController extends Controller
{
    public function listTerm()
    {
        $terms = Term::with(['academicYear', 'calendar'])
            ->orderByDesc('start_date')
            ->get();

        return view('term.list', compact('terms'));
    }

    public function addTerm()
    {
        $academicYears = AcademicYear::open()
            ->orderByDesc('start_date')
            ->get();

        return view('term.add', compact('academicYears'));
    }

    public function insertTerm(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:50',
            'academic_year_id' => 'required|exists:academic_years,id',
            'term_number' => 'required|integer|min:1|max:4',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $year = AcademicYear::findOrFail($request->academic_year_id);

        if ($year->isClosed()) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Cannot add terms to a closed academic year.');
        }

        $this->assertTermDatesWithinYear($year, $request->start_date, $request->end_date);

        $exists = Term::where('academic_year_id', $request->academic_year_id)
            ->where('term_number', $request->term_number)
            ->exists();

        if ($exists) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'A term with this number already exists under the selected academic year.');
        }

        $hasExistingTerm = Term::exists();

        Term::create([
            'name' => $request->name,
            'academic_year_id' => $request->academic_year_id,
            'term_number' => $request->term_number,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'active' => $hasExistingTerm ? false : true,
        ]);

        if (! $hasExistingTerm && ! $year->is_current) {
            $year->activate();
        }

        return redirect()->route('termlist')
            ->with('success', $hasExistingTerm
                ? 'Term created successfully.'
                : 'First term created and set as active.');
    }

    public function updateTerm($id)
    {
        $term = Term::with('academicYear')->findOrFail($id);
        $academicYears = AcademicYear::open()
            ->orderByDesc('start_date')
            ->get();

        // Allow current year even if somehow filtered
        if ($term->academicYear && $academicYears->where('id', $term->academic_year_id)->isEmpty()) {
            $academicYears->push($term->academicYear);
        }

        return view('term.edit', compact('term', 'academicYears'));
    }

    public function editTerm($id, Request $request)
    {
        $term = Term::with('academicYear')->findOrFail($id);

        if ($term->belongsToClosedYear()) {
            return redirect()->route('termlist')
                ->with('error', 'Terms under a closed academic year cannot be edited.');
        }

        $request->validate([
            'name' => 'required|string|max:50',
            'academic_year_id' => 'required|exists:academic_years,id',
            'term_number' => 'required|integer|min:1|max:4',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'active' => 'nullable|boolean',
        ]);

        $year = AcademicYear::findOrFail($request->academic_year_id);

        if ($year->isClosed()) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Cannot move a term into a closed academic year.');
        }

        $this->assertTermDatesWithinYear($year, $request->start_date, $request->end_date);

        $exists = Term::where('academic_year_id', $request->academic_year_id)
            ->where('term_number', $request->term_number)
            ->where('id', '!=', $id)
            ->exists();

        if ($exists) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'A term with this number already exists under the selected academic year.');
        }

        $isActive = $request->boolean('active');

        $term->update([
            'name' => $request->name,
            'academic_year_id' => $request->academic_year_id,
            'term_number' => $request->term_number,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'active' => $isActive ? true : $term->active,
        ]);

        if ($isActive) {
            $term->fresh()->activate();
        }

        return redirect()->route('termlist')->with('success', 'Term updated successfully.');
    }

    public function activate($id)
    {
        $term = Term::with('academicYear')->findOrFail($id);

        if ($term->belongsToClosedYear()) {
            return redirect()->route('termlist')
                ->with('error', 'Cannot activate a term under a closed academic year.');
        }

        $term->activate();

        return redirect()->route('termlist')
            ->with('success', $term->name.' is now the active term.');
    }

    public function delete($id)
    {
        $term = Term::findOrFail($id);

        if ($term->active) {
            return redirect()->back()
                ->with('error', 'Cannot delete the active term. Activate another term first.');
        }

        if ($term->hasEnrollments()) {
            return redirect()->back()
                ->with('error', 'Cannot delete a term that has learner enrollments.');
        }

        if ($term->hasInvoices()) {
            return redirect()->back()
                ->with('error', 'Cannot delete a term that has fee invoices.');
        }

        $term->calendar?->delete();
        $term->delete();

        return redirect()->back()->with('success', 'Term deleted successfully.');
    }

    private function assertTermDatesWithinYear(AcademicYear $year, string $startDate, ?string $endDate): void
    {
        if ($year->start_date && $startDate < $year->start_date->toDateString()) {
            throw ValidationException::withMessages([
                'start_date' => 'Term start date must be on or after the academic year start ('.$year->start_date->format('d M Y').').',
            ]);
        }

        if ($year->end_date && $startDate > $year->end_date->toDateString()) {
            throw ValidationException::withMessages([
                'start_date' => 'Term start date must be on or before the academic year end ('.$year->end_date->format('d M Y').').',
            ]);
        }

        if ($endDate && $year->end_date && $endDate > $year->end_date->toDateString()) {
            throw ValidationException::withMessages([
                'end_date' => 'Term end date must be on or before the academic year end ('.$year->end_date->format('d M Y').').',
            ]);
        }

        if ($endDate && $year->start_date && $endDate < $year->start_date->toDateString()) {
            throw ValidationException::withMessages([
                'end_date' => 'Term end date must be on or after the academic year start ('.$year->start_date->format('d M Y').').',
            ]);
        }
    }
}
