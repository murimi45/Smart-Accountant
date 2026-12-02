<?php

namespace App\Models;

use App\Models\Scopes\SchoolScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Teacher extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'school_id',
        'user_id',
        'full_name',
        'tsc_number',
        'phone',
        'email',
        'status',
        'is_headteacher',
        'can_moderate',
        'can_publish_reports',
    ];

    protected $casts = [
        'is_headteacher' => 'boolean',
        'can_moderate' => 'boolean',
        'can_publish_reports' => 'boolean',
    ];

    public const STATUS_ACTIVE = 'active';
    public const STATUS_INACTIVE = 'inactive';

    protected static function booted()
    {
        static::addGlobalScope(new SchoolScope);

        static::creating(function (Teacher $teacher) {
            if (auth()->check() && ! $teacher->school_id) {
                $teacher->school_id = auth()->user()->school_id;
            }
        });
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(Schools::class, 'school_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function subjectAssignments()
    {
        return $this->hasMany(TeacherSubjectAssignment::class);
    }

    public function classTeacherPosts()
    {
        return $this->hasMany(ClassTeacher::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    public function canModerateResults(): bool
    {
        return $this->can_moderate || $this->is_headteacher;
    }

    public function canPublishReports(): bool
    {
        return $this->can_publish_reports || $this->is_headteacher;
    }
}
