<?php

namespace App\Models;

use App\Models\Scopes\SchoolScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportCardVersion extends Model
{
    protected $fillable = [
        'school_id',
        'report_card_id',
        'version',
        'snapshot',
        'published_at',
        'published_by',
    ];

    protected $casts = [
        'snapshot' => 'array',
        'published_at' => 'datetime',
        'version' => 'integer',
    ];

    protected static function booted()
    {
        static::addGlobalScope(new SchoolScope);

        static::creating(function (ReportCardVersion $version) {
            if (auth()->check() && ! $version->school_id) {
                $version->school_id = auth()->user()->school_id;
            }
        });
    }

    public function card(): BelongsTo
    {
        return $this->belongsTo(ReportCard::class, 'report_card_id');
    }

    public function publisher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'published_by');
    }
}
