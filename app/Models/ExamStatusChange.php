<?php

namespace App\Models;

use App\Models\Scopes\SchoolScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExamStatusChange extends Model
{
    public const ACTION_OPENED = 'opened';
    public const ACTION_CLOSED = 'closed';
    public const ACTION_PUBLISHED = 'published';
    public const ACTION_REOPENED = 'reopened';
    public const ACTION_UNPUBLISHED = 'unpublished';
    public const ACTION_WINDOW_CHANGED = 'window_changed';

    protected $fillable = [
        'school_id',
        'exam_id',
        'user_id',
        'action',
        'from_status',
        'to_status',
        'old_open_date',
        'old_close_date',
        'new_open_date',
        'new_close_date',
        'reason',
    ];

    protected $casts = [
        'old_open_date' => 'date',
        'old_close_date' => 'date',
        'new_open_date' => 'date',
        'new_close_date' => 'date',
    ];

    protected static function booted()
    {
        static::addGlobalScope(new SchoolScope);

        static::creating(function (ExamStatusChange $row) {
            if (auth()->check() && ! $row->school_id) {
                $row->school_id = auth()->user()->school_id;
            }
        });
    }

    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function actionLabel(): string
    {
        return match ($this->action) {
            self::ACTION_OPENED => 'Opened for marks',
            self::ACTION_CLOSED => 'Closed',
            self::ACTION_PUBLISHED => 'Published',
            self::ACTION_REOPENED => 'Reopened',
            self::ACTION_UNPUBLISHED => 'Unpublished',
            self::ACTION_WINDOW_CHANGED => 'Marks window changed',
            default => ucfirst(str_replace('_', ' ', (string) $this->action)),
        };
    }
}
