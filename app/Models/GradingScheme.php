<?php

namespace App\Models;

use App\Models\Scopes\SchoolScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class GradingScheme extends Model
{
    use SoftDeletes;

    public const KIND_MARKS = 'marks';
    public const KIND_CBC = 'cbc';

    public const KINDS = [
        self::KIND_MARKS => 'Marks (letter or points)',
        self::KIND_CBC => 'CBC level',
    ];

    public const STATUS_ACTIVE = 'active';
    public const STATUS_INACTIVE = 'inactive';

    protected $fillable = [
        'school_id',
        'name',
        'kind',
        'rankings_enabled',
        'is_default',
        'status',
        'description',
    ];

    protected $casts = [
        'rankings_enabled' => 'boolean',
        'is_default' => 'boolean',
    ];

    protected static function booted()
    {
        static::addGlobalScope(new SchoolScope);

        static::creating(function (GradingScheme $scheme) {
            if (auth()->check() && ! $scheme->school_id) {
                $scheme->school_id = auth()->user()->school_id;
            }
        });
    }

    public function bands(): HasMany
    {
        return $this->hasMany(GradingBand::class)->orderByDesc('min_percent')->orderBy('sort_order');
    }

    public function exams(): HasMany
    {
        return $this->hasMany(Exam::class);
    }

    public function isCbc(): bool
    {
        return $this->kind === self::KIND_CBC;
    }

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    /** Rankings follow the scheme tick, for marks and for CBC. */
    public function allowsRankings(): bool
    {
        return $this->rankings_enabled;
    }

    public function kindLabel(): string
    {
        return self::KINDS[$this->kind] ?? ucfirst((string) $this->kind);
    }

    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }
}
