<?php

namespace App\Http\Controllers;

use App\Models\AcademicCalendar;
use App\Models\AcademicYear;
use App\Models\Term;
use Illuminate\Http\Request;

class AcademicCalendarController extends Controller
{
    public function index(Request $request)
    {
        $years = AcademicYear::orderByDesc('start_date')->get();
        $selectedYearId = $request->get('academic_year_id')
            ?: AcademicYear::current()?->id
            ?: $years->first()?->id;

        $terms = collect();
        $calendars = collect();

        if ($selectedYearId) {
            $terms = Term::with('calendar')
                ->where('academic_year_id', $selectedYearId)
                ->orderBy('term_number')
                ->get();

            $calendars = AcademicCalendar::where('academic_year_id', $selectedYearId)
                ->get()
                ->keyBy('term_id');
        }

        return view('academic.calendar.index', compact('years', 'selectedYearId', 'terms', 'calendars'));
    }

    public function edit(Term $term)
    {
        $term->load('academicYear', 'calendar');

        if ($term->belongsToClosedYear()) {
            return redirect()->route('academic.calendar.index')
                ->with('error', 'Calendar for closed academic years cannot be edited.');
        }

        $calendar = $term->calendar ?: new AcademicCalendar([
            'school_id' => auth()->user()->school_id,
            'academic_year_id' => $term->academic_year_id,
            'term_id' => $term->id,
            'opening_date' => $term->start_date,
            'closing_date' => $term->end_date,
        ]);

        return view('academic.calendar.edit', compact('term', 'calendar'));
    }

    public function update(Request $request, Term $term)
    {
        if ($term->belongsToClosedYear()) {
            return redirect()->route('academic.calendar.index')
                ->with('error', 'Calendar for closed academic years cannot be edited.');
        }

        $data = $request->validate([
            'opening_date' => 'nullable|date',
            'closing_date' => 'nullable|date|after_or_equal:opening_date',
            'midterm_start' => 'nullable|date',
            'midterm_end' => 'nullable|date|after_or_equal:midterm_start',
            'endterm_start' => 'nullable|date',
            'endterm_end' => 'nullable|date|after_or_equal:endterm_start',
            'report_card_deadline' => 'nullable|date',
            'next_term_opening_date' => 'nullable|date',
            'notes' => 'nullable|string|max:2000',
        ]);

        AcademicCalendar::updateOrCreate(
            [
                'school_id' => auth()->user()->school_id,
                'term_id' => $term->id,
            ],
            array_merge($data, [
                'academic_year_id' => $term->academic_year_id,
            ])
        );

        return redirect()
            ->route('academic.calendar.index', ['academic_year_id' => $term->academic_year_id])
            ->with('success', 'Academic calendar saved for '.$term->name.'.');
    }
}
