<?php

namespace App\Models;

use App\Models\Scopes\SchoolScope;
use Illuminate\Database\Eloquent\Model;

class AttendanceSetting extends Model
{
    public const LATE_PRESENT = 'present';

    public const LATE_ABSENT = 'absent';

    public const LATE_RULES = [
        self::LATE_PRESENT => 'Late counts as attended',
        self::LATE_ABSENT => 'Late counts as absent',
    ];

    public const DAYS = [
        1 => 'Monday',
        2 => 'Tuesday',
        3 => 'Wednesday',
        4 => 'Thursday',
        5 => 'Friday',
        6 => 'Saturday',
        7 => 'Sunday',
    ];

    protected $fillable = [
        'school_id',
        'sessions',
        'school_days',
        'required_days',
        'late_counts_as',
    ];

    protected $casts = [
        'sessions' => 'array',
        'school_days' => 'array',
        'required_days' => 'integer',
    ];

    protected static function booted()
    {
        static::addGlobalScope(new SchoolScope);

        static::creating(function (AttendanceSetting $setting) {
            if (auth()->check() && ! $setting->school_id) {
                $setting->school_id = auth()->user()->school_id;
            }
        });
    }

    public function lateCountsAsAbsent(): bool
    {
        return $this->late_counts_as === self::LATE_ABSENT;
    }
}
