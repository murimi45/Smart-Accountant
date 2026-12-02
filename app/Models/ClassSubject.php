<?php

namespace App\Models;

use App\Models\Scopes\SchoolScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClassSubject extends Model
{
    protected $fillable = [
        'school_id',
        'academic_year_id',
        'class_id',
        'stream_id',
        'subject_id',
        'is_compulsory',
        'max_marks',
    ];

    protected $casts = [
        'is_compulsory' => 'boolean',
        'max_marks' => 'decimal:2',
    ];

    protected static function booted()
    {
        static::addGlobalScope(new SchoolScope);

        static::creating(function (ClassSubject $row) {
            if (auth()->check() && ! $row->school_id) {
                $row->school_id = auth()->user()->school_id;
            }
        });
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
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

    public function effectiveMaxMarks(): float
    {
        return (float) ($this->max_marks ?? $this->subject?->max_marks ?? 100);
    }

    public function streamLabel(): string
    {
        return $this->stream?->name ?? 'All streams';
    }
}
