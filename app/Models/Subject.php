<?php

namespace App\Models;

use App\Models\Scopes\SchoolScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Subject extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'school_id',
        'name',
        'code',
        'is_compulsory',
        'max_marks',
        'description',
        'status',
        'sort_order',
    ];

    protected $casts = [
        'is_compulsory' => 'boolean',
        'max_marks' => 'decimal:2',
        'sort_order' => 'integer',
    ];

    public const STATUS_ACTIVE = 'active';
    public const STATUS_INACTIVE = 'inactive';

    protected static function booted()
    {
        static::addGlobalScope(new SchoolScope);

        static::creating(function (Subject $subject) {
            if (auth()->check() && ! $subject->school_id) {
                $subject->school_id = auth()->user()->school_id;
            }
        });
    }

    public function classSubjects(): HasMany
    {
        return $this->hasMany(ClassSubject::class);
    }

    public function teacherAssignments(): HasMany
    {
        return $this->hasMany(TeacherSubjectAssignment::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }
}
