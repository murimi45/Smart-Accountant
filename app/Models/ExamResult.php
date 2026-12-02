<?php

namespace App\Models;

use App\Models\Scopes\SchoolScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Stored grade for one learner on one approved register.
 * Class, year and term are copied here so promotion can move the learner
 * without rewriting or deleting the result.
 */
class ExamResult extends Model
{
    protected $fillable = [
        'school_id',
        'exam_id',
        'exam_mark_sheet_id',
        'exam_mark_id',
        'academic_year_id',
        'term_id',
        'class_id',
        'stream_id',
        'subject_id',
        'student_id',
        'enrollment_id',
        'grading_scheme_id',
        'scheme_kind',
        'entry',
        'score',
        'max_marks',
        'percentage',
        'grade_label',
        'grade_points',
        'grade_remark',
        'exam_weight',
        'weighted_score',
        'position',
        'computed_at',
    ];

    protected $casts = [
        'score' => 'decimal:2',
        'max_marks' => 'decimal:2',
        'percentage' => 'decimal:2',
        'grade_points' => 'decimal:2',
        'exam_weight' => 'decimal:2',
        'weighted_score' => 'decimal:2',
        'position' => 'integer',
        'computed_at' => 'datetime',
    ];

    protected static function booted()
    {
        static::addGlobalScope(new SchoolScope);

        static::creating(function (ExamResult $result) {
            if (auth()->check() && ! $result->school_id) {
                $result->school_id = auth()->user()->school_id;
            }
        });
    }

    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class);
    }

    public function sheet(): BelongsTo
    {
        return $this->belongsTo(ExamMarkSheet::class, 'exam_mark_sheet_id');
    }

    public function mark(): BelongsTo
    {
        return $this->belongsTo(ExamMark::class, 'exam_mark_id');
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function term(): BelongsTo
    {
        return $this->belongsTo(Term::class);
    }

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(Classes::class, 'class_id');
    }

    public function stream(): BelongsTo
    {
        return $this->belongsTo(Stream::class);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(StudentEnrollment::class);
    }

    public function gradingScheme(): BelongsTo
    {
        return $this->belongsTo(GradingScheme::class);
    }

    public function isMark(): bool
    {
        return $this->entry === ExamMark::ENTRY_MARK;
    }

    public static function formatNumber(float|string|null $value): string
    {
        if ($value === null || $value === '') {
            return '—';
        }

        return rtrim(rtrim(number_format((float) $value, 2, '.', ''), '0'), '.');
    }
}
