<?php

namespace App\Models;

use App\Models\Scopes\SchoolScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExamMarkSheet extends Model
{
    public const STATUS_DRAFT = 'draft';
    public const STATUS_SUBMITTED = 'submitted';
    public const STATUS_UNDER_REVIEW = 'under_review';
    public const STATUS_RETURNED = 'returned';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_LOCKED = 'locked';
    public const STATUS_PUBLISHED = 'published';

    public const STATUSES = [
        self::STATUS_DRAFT => 'Draft',
        self::STATUS_SUBMITTED => 'Submitted',
        self::STATUS_UNDER_REVIEW => 'Under review',
        self::STATUS_RETURNED => 'Returned',
        self::STATUS_APPROVED => 'Approved',
        self::STATUS_LOCKED => 'Locked',
        self::STATUS_PUBLISHED => 'Published',
    ];

    /** Registers whose marks are official enough to grade and analyse. */
    public const GRADED_STATUSES = [
        self::STATUS_APPROVED,
        self::STATUS_LOCKED,
        self::STATUS_PUBLISHED,
    ];

    protected $fillable = [
        'school_id',
        'exam_id',
        'class_id',
        'stream_id',
        'stream_scope',
        'subject_id',
        'status',
        'submitted_at',
        'submitted_by',
        'reviewed_at',
        'reviewed_by',
        'return_reason',
        'approved_at',
        'approved_by',
        'locked_at',
        'locked_by',
        'published_at',
        'published_by',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'reviewed_at' => 'datetime',
        'approved_at' => 'datetime',
        'locked_at' => 'datetime',
        'published_at' => 'datetime',
    ];

    protected static function booted()
    {
        static::addGlobalScope(new SchoolScope);

        static::creating(function (ExamMarkSheet $sheet) {
            if (auth()->check() && ! $sheet->school_id) {
                $sheet->school_id = auth()->user()->school_id;
            }
            $sheet->stream_scope = $sheet->stream_id ?: 0;
            if (! $sheet->status) {
                $sheet->status = self::STATUS_DRAFT;
            }
        });
    }

    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class);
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

    public function marks(): HasMany
    {
        return $this->hasMany(ExamMark::class);
    }

    public function submitter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst(str_replace('_', ' ', (string) $this->status));
    }

    public function isEditable(): bool
    {
        return in_array($this->status, [self::STATUS_DRAFT, self::STATUS_RETURNED], true);
    }

    public function isGraded(): bool
    {
        return in_array($this->status, self::GRADED_STATUSES, true);
    }

    public function classStreamLabel(): string
    {
        $class = $this->schoolClass?->name ?? 'Class';
        $stream = $this->stream?->name;

        return $stream ? "{$class} {$stream}" : $class;
    }
}
