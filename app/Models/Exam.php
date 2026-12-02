<?php

namespace App\Models;

use App\Models\Scopes\SchoolScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * An assessment instance, e.g. "End Term 2 Examination — 2026".
 *
 * Status meaning:
 *  draft     Admin is configuring. Teachers cannot enter marks.
 *  open      Teachers may enter marks, but only inside the marks window.
 *  closed    Mark entry finished. Teachers cannot modify results. Admin can review.
 *  published Results officially released. Changes need an authorised reopening.
 */
class Exam extends Model
{
    public const STATUS_DRAFT = 'draft';
    public const STATUS_OPEN = 'open';
    public const STATUS_CLOSED = 'closed';
    public const STATUS_PUBLISHED = 'published';

    public const STATUSES = [
        self::STATUS_DRAFT => 'Draft',
        self::STATUS_OPEN => 'Open',
        self::STATUS_CLOSED => 'Closed',
        self::STATUS_PUBLISHED => 'Published',
    ];

    protected $fillable = [
        'school_id',
        'assessment_type_id',
        'grading_scheme_id',
        'academic_year_id',
        'term_id',
        'name',
        'description',
        'status',
        'marks_open_date',
        'marks_close_date',
        'weight',
        'opened_at',
        'closed_at',
        'published_at',
        'created_by',
    ];

    protected $casts = [
        'marks_open_date' => 'date',
        'marks_close_date' => 'date',
        'weight' => 'decimal:2',
        'opened_at' => 'datetime',
        'closed_at' => 'datetime',
        'published_at' => 'datetime',
    ];

    protected static function booted()
    {
        static::addGlobalScope(new SchoolScope);

        static::creating(function (Exam $exam) {
            if (auth()->check()) {
                if (! $exam->school_id) {
                    $exam->school_id = auth()->user()->school_id;
                }
                if (! $exam->created_by) {
                    $exam->created_by = auth()->id();
                }
            }
            if (! $exam->status) {
                $exam->status = self::STATUS_DRAFT;
            }
        });
    }

    // ── Relationships ────────────────────────────────────────────
    public function assessmentType(): BelongsTo
    {
        return $this->belongsTo(AssessmentType::class)->withTrashed();
    }

    public function gradingScheme(): BelongsTo
    {
        return $this->belongsTo(GradingScheme::class)->withTrashed();
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function term(): BelongsTo
    {
        return $this->belongsTo(Term::class);
    }

    public function classes(): HasMany
    {
        return $this->hasMany(ExamClass::class);
    }

    public function subjects(): HasMany
    {
        return $this->hasMany(ExamSubject::class);
    }

    public function statusChanges(): HasMany
    {
        return $this->hasMany(ExamStatusChange::class)->latest('id');
    }

    public function markSheets(): HasMany
    {
        return $this->hasMany(ExamMarkSheet::class);
    }

    // ── Status helpers ───────────────────────────────────────────
    public function isDraft(): bool
    {
        return $this->status === self::STATUS_DRAFT;
    }

    public function isOpen(): bool
    {
        return $this->status === self::STATUS_OPEN;
    }

    public function isClosed(): bool
    {
        return $this->status === self::STATUS_CLOSED;
    }

    public function isPublished(): bool
    {
        return $this->status === self::STATUS_PUBLISHED;
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst((string) $this->status);
    }

    public function isLockedByYear(): bool
    {
        return (bool) $this->academicYear?->isClosed();
    }

    // ── Marks window (strict) ────────────────────────────────────
    public function windowHasStarted(?Carbon $at = null): bool
    {
        if (! $this->marks_open_date) {
            return false;
        }

        $at = ($at ?? now())->copy()->startOfDay();

        return $at->greaterThanOrEqualTo($this->marks_open_date->copy()->startOfDay());
    }

    public function windowHasEnded(?Carbon $at = null): bool
    {
        if (! $this->marks_close_date) {
            return false;
        }

        $at = ($at ?? now())->copy()->startOfDay();

        return $at->greaterThan($this->marks_close_date->copy()->startOfDay());
    }

    public function windowIsActive(?Carbon $at = null): bool
    {
        return $this->windowHasStarted($at) && ! $this->windowHasEnded($at);
    }

    /**
     * The single backend rule for "may teachers enter or change marks right now?".
     * Stage 4 mark entry must call this — it cannot be bypassed from the UI.
     */
    public function acceptsMarks(?Carbon $at = null): bool
    {
        return $this->isOpen()
            && ! $this->isLockedByYear()
            && $this->windowIsActive($at);
    }

    /**
     * Human label that distinguishes the stored status from what teachers experience.
     * (We deliberately do not flip stored status on a schedule.)
     */
    public function effectiveState(): string
    {
        if (! $this->isOpen()) {
            return $this->statusLabel();
        }

        if (! $this->windowHasStarted()) {
            return 'Open · starts '.($this->marks_open_date?->format('d M Y') ?? 'soon');
        }

        if ($this->windowHasEnded()) {
            return 'Open · window ended';
        }

        return 'Open · accepting marks';
    }

    // ── Structure rules ──────────────────────────────────────────
    /** True once a learner has a mark, absence or exemption on this exam. */
    public function hasMarks(): bool
    {
        return ExamMark::whereHas('sheet', fn ($q) => $q->where('exam_id', $this->id))
            ->where('entry', '!=', ExamMark::ENTRY_MISSING)
            ->exists();
    }

    public function canEditDetails(): bool
    {
        return ! $this->isPublished() && ! $this->isLockedByYear();
    }

    /** Year, term, type and window dates can only be changed freely while drafting. */
    public function canEditCoreFields(): bool
    {
        return $this->isDraft() && ! $this->isLockedByYear();
    }

    /** Classes, learning areas and max marks. Locked once closed/published or marks exist. */
    public function canEditStructure(): bool
    {
        return in_array($this->status, [self::STATUS_DRAFT, self::STATUS_OPEN], true)
            && ! $this->isLockedByYear()
            && ! $this->hasMarks();
    }

    public function canBeDeleted(): bool
    {
        return $this->isDraft() && ! $this->hasMarks() && ! $this->isLockedByYear();
    }

    // ── Max marks ────────────────────────────────────────────────
    /** Default max marks from the Stage 2 allocation (class-wide row preferred). */
    public function defaultMaxMarks(int $classId, int $subjectId): float
    {
        $allocation = ClassSubject::with('subject')
            ->where('academic_year_id', $this->academic_year_id)
            ->where('class_id', $classId)
            ->where('subject_id', $subjectId)
            ->orderByRaw('stream_id is null desc')
            ->first();

        if ($allocation) {
            return $allocation->effectiveMaxMarks();
        }

        return (float) (Subject::find($subjectId)?->max_marks ?? 100);
    }

    /** Freeze defaults into the exam so later allocation edits do not move the goalposts. */
    public function snapshotMaxMarks(): void
    {
        $this->subjects()->whereNull('max_marks')->get()->each(function (ExamSubject $row) {
            $row->update(['max_marks' => $this->defaultMaxMarks($row->class_id, $row->subject_id)]);
        });
    }

    // ── Participation ────────────────────────────────────────────
    /** Does this exam include the class, and (if given) the stream? */
    public function includesClassStream(int $classId, ?int $streamId = null): bool
    {
        $rows = $this->classes->where('class_id', $classId);

        if ($rows->isEmpty()) {
            return false;
        }

        if ($streamId === null || $rows->contains(fn ($r) => $r->stream_id === null)) {
            return true;
        }

        return $rows->contains(fn ($r) => (int) $r->stream_id === $streamId);
    }

    public function includesSubject(int $classId, int $subjectId): bool
    {
        return $this->subjects->contains(
            fn ($r) => (int) $r->class_id === $classId && (int) $r->subject_id === $subjectId
        );
    }
}
