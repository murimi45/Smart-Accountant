<?php

namespace App\Models;

use App\Models\Scopes\SchoolScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExamSubject extends Model
{
    protected $fillable = [
        'school_id',
        'exam_id',
        'class_id',
        'subject_id',
        'max_marks',
    ];

    protected $casts = [
        'max_marks' => 'decimal:2',
    ];

    protected static function booted()
    {
        static::addGlobalScope(new SchoolScope);

        static::creating(function (ExamSubject $row) {
            if (auth()->check() && ! $row->school_id) {
                $row->school_id = auth()->user()->school_id;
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

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class)->withTrashed();
    }

    /** Override if set (or frozen when the exam opened), otherwise the allocation default. */
    public function effectiveMaxMarks(): float
    {
        if ($this->max_marks !== null) {
            return (float) $this->max_marks;
        }

        return $this->exam->defaultMaxMarks($this->class_id, $this->subject_id);
    }
}
