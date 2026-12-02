<?php

namespace App\Models;

use App\Models\Scopes\SchoolScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AttendanceMark extends Model
{
    public const PRESENT = 'present';

    public const ABSENT = 'absent';

    public const LATE = 'late';

    public const EXCUSED = 'excused';

    public const STATUSES = [
        self::PRESENT => 'Present',
        self::ABSENT => 'Absent',
        self::LATE => 'Late',
        self::EXCUSED => 'Excused',
    ];

    protected $fillable = [
        'school_id',
        'attendance_register_id',
        'student_id',
        'enrollment_id',
        'status',
    ];

    protected static function booted()
    {
        static::addGlobalScope(new SchoolScope);

        static::creating(function (AttendanceMark $mark) {
            if (auth()->check() && ! $mark->school_id) {
                $mark->school_id = auth()->user()->school_id;
            }
        });
    }

    public function register(): BelongsTo
    {
        return $this->belongsTo(AttendanceRegister::class, 'attendance_register_id');
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}
