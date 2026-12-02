<?php

namespace App\Models;

use App\Models\Scopes\SchoolScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AcademicCalendar extends Model
{
    protected $fillable = [
        'school_id',
        'academic_year_id',
        'term_id',
        'opening_date',
        'closing_date',
        'midterm_start',
        'midterm_end',
        'endterm_start',
        'endterm_end',
        'report_card_deadline',
        'next_term_opening_date',
        'notes',
    ];

    protected $casts = [
        'opening_date' => 'date',
        'closing_date' => 'date',
        'midterm_start' => 'date',
        'midterm_end' => 'date',
        'endterm_start' => 'date',
        'endterm_end' => 'date',
        'report_card_deadline' => 'date',
        'next_term_opening_date' => 'date',
    ];

    protected static function booted()
    {
        static::addGlobalScope(new SchoolScope);

        static::creating(function (AcademicCalendar $calendar) {
            if (auth()->check() && ! $calendar->school_id) {
                $calendar->school_id = auth()->user()->school_id;
            }
        });
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(Schools::class, 'school_id');
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function term(): BelongsTo
    {
        return $this->belongsTo(Term::class);
    }

    public function hasKeyDates(): bool
    {
        return $this->opening_date
            || $this->closing_date
            || $this->report_card_deadline
            || $this->next_term_opening_date;
    }
}
