<?php

namespace App\Http\Controllers;

use App\Models\AcademicCalendar;
use App\Models\AcademicYear;
use App\Models\Classes;
use App\Models\Stream;
use App\Models\Term;

class AcademicSetupController extends Controller
{
    public function index()
    {
        $currentYear = AcademicYear::current();
        $currentTerm = Term::current();
        $yearCount = AcademicYear::count();
        $termCount = Term::count();
        $classCount = Classes::count();
        $streamCount = Stream::count();

        $calendar = $currentTerm
            ? AcademicCalendar::where('term_id', $currentTerm->id)->first()
            : null;

        $upcomingDeadlines = collect([
            ['label' => 'Report card deadline', 'date' => $calendar?->report_card_deadline],
            ['label' => 'Term closing', 'date' => $calendar?->closing_date ?? $currentTerm?->end_date],
            ['label' => 'Next term opening', 'date' => $calendar?->next_term_opening_date],
            ['label' => 'End-term exams start', 'date' => $calendar?->endterm_start],
        ])->filter(fn ($row) => filled($row['date']))
            ->sortBy('date')
            ->values();

        return view('academic.setup', compact(
            'currentYear',
            'currentTerm',
            'yearCount',
            'termCount',
            'classCount',
            'streamCount',
            'calendar',
            'upcomingDeadlines'
        ));
    }
}

