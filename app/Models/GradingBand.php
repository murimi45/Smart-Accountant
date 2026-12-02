<?php

namespace App\Models;

use App\Models\Scopes\SchoolScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GradingBand extends Model
{
    protected $fillable = [
        'school_id',
        'grading_scheme_id',
        'label',
        'min_percent',
        'max_percent',
        'points',
        'remark',
        'sort_order',
    ];

    protected $casts = [
        'min_percent' => 'decimal:2',
        'max_percent' => 'decimal:2',
        'points' => 'decimal:2',
        'sort_order' => 'integer',
    ];

    protected static function booted()
    {
        static::addGlobalScope(new SchoolScope);

        static::creating(function (GradingBand $band) {
            if (auth()->check() && ! $band->school_id) {
                $band->school_id = auth()->user()->school_id;
            }
        });
    }

    public function scheme(): BelongsTo
    {
        return $this->belongsTo(GradingScheme::class, 'grading_scheme_id');
    }

    public function rangeLabel(): string
    {
        return ExamResult::formatNumber($this->min_percent).'–'.ExamResult::formatNumber($this->max_percent).'%';
    }
}
