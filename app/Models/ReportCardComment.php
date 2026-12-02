<?php

namespace App\Models;

use App\Models\Scopes\SchoolScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportCardComment extends Model
{
    protected $fillable = [
        'school_id',
        'report_card_id',
        'subject_id',
        'comment',
        'updated_by',
    ];

    protected static function booted()
    {
        static::addGlobalScope(new SchoolScope);

        static::creating(function (ReportCardComment $comment) {
            if (auth()->check() && ! $comment->school_id) {
                $comment->school_id = auth()->user()->school_id;
            }
        });
    }

    public function card(): BelongsTo
    {
        return $this->belongsTo(ReportCard::class, 'report_card_id');
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }
}
