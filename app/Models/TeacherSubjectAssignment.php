<?php

namespace App\Models;

use App\Models\Scopes\SchoolScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TeacherSubjectAssignment extends Model
{
    protected $fillable = [
        'school_id',
        'academic_year_id',
        'term_id',
        'teacher_id',
        'subject_id',
        'class_id',
        'stream_id',
    ];

    protected static function booted()
    {
        static::addGlobalScope(new SchoolScope);

        static::creating(function (TeacherSubjectAssignment $row) {
            if (auth()->check() && ! $row->school_id) {
                $row->school_id = auth()->user()->school_id;
            }
        });
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function term(): BelongsTo
    {
        return $this->belongsTo(Term::class);
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(Classes::class, 'class_id');
    }

    public function stream(): BelongsTo
    {
        return $this->belongsTo(Stream::class);
    }

    public function streamLabel(): string
    {
        return $this->stream?->name ?? 'All streams';
    }

    public function classStreamLabel(): string
    {
        $class = $this->schoolClass?->name ?? 'Class';
        $stream = $this->stream?->name;

        return $stream ? "{$class} {$stream}" : $class;
    }
}
