<?php

namespace App\Models;

use App\Models\Scopes\SchoolScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class AssessmentType extends Model
{
    use SoftDeletes;

    public const STATUS_ACTIVE = 'active';
    public const STATUS_INACTIVE = 'inactive';

    /** Broad grouping so later stages can treat kinds of assessment differently. */
    public const CATEGORIES = [
        'exam' => 'Examination',
        'cat' => 'Continuous assessment test',
        'project' => 'Project',
        'practical' => 'Practical',
        'cbc' => 'CBC assessment',
        'other' => 'Other',
    ];

    protected $fillable = [
        'school_id',
        'name',
        'code',
        'category',
        'description',
        'status',
        'sort_order',
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];

    protected static function booted()
    {
        static::addGlobalScope(new SchoolScope);

        static::creating(function (AssessmentType $type) {
            if (auth()->check() && ! $type->school_id) {
                $type->school_id = auth()->user()->school_id;
            }
        });
    }

    public function exams(): HasMany
    {
        return $this->hasMany(Exam::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? ucfirst((string) $this->category);
    }
}
