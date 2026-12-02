<?php

namespace App\Models;

use App\Models\Scopes\SchoolScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ReportCard extends Model
{
    public const STATUS_DRAFT = 'draft';

    public const STATUS_PUBLISHED = 'published';

    protected $fillable = [
        'school_id',
        'academic_year_id',
        'term_id',
        'student_id',
        'enrollment_id',
        'class_id',
        'stream_id',
        'status',
        'class_teacher_comment',
        'headteacher_comment',
        'published_at',
        'published_by',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    protected static function booted()
    {
        static::addGlobalScope(new SchoolScope);

        static::creating(function (ReportCard $card) {
            if (auth()->check() && ! $card->school_id) {
                $card->school_id = auth()->user()->school_id;
            }
            if (! $card->status) {
                $card->status = self::STATUS_DRAFT;
            }
        });
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function term(): BelongsTo
    {
        return $this->belongsTo(Term::class);
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(StudentEnrollment::class);
    }

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(Classes::class, 'class_id');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(ReportCardComment::class);
    }

    public function versions(): HasMany
    {
        return $this->hasMany(ReportCardVersion::class)->orderByDesc('version');
    }

    public function isPublished(): bool
    {
        return $this->status === self::STATUS_PUBLISHED;
    }
}
