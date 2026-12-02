<?php

namespace App\Models;

use App\Models\Scopes\SchoolScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExamMark extends Model
{
    public const ENTRY_MARK = 'mark';
    public const ENTRY_ABSENT = 'absent';
    public const ENTRY_EXEMPT = 'exempt';
    public const ENTRY_MISSING = 'missing';

    public const ENTRIES = [
        self::ENTRY_MISSING => 'Missing',
        self::ENTRY_MARK => 'Mark',
        self::ENTRY_ABSENT => 'Absent',
        self::ENTRY_EXEMPT => 'Exempt',
    ];

    protected $fillable = [
        'school_id',
        'exam_mark_sheet_id',
        'student_id',
        'enrollment_id',
        'entry',
        'score',
    ];

    protected $casts = [
        'score' => 'decimal:2',
    ];

    protected static function booted()
    {
        static::addGlobalScope(new SchoolScope);

        static::creating(function (ExamMark $mark) {
            if (auth()->check() && ! $mark->school_id) {
                $mark->school_id = auth()->user()->school_id;
            }
        });
    }

    public function sheet(): BelongsTo
    {
        return $this->belongsTo(ExamMarkSheet::class, 'exam_mark_sheet_id');
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(StudentEnrollment::class);
    }

    public function isEntered(): bool
    {
        return $this->entry !== self::ENTRY_MISSING;
    }
}
