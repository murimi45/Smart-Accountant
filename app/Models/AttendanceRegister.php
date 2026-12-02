<?php

namespace App\Models;

use App\Models\Scopes\SchoolScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AttendanceRegister extends Model
{
    protected $fillable = [
        'school_id',
        'academic_year_id',
        'term_id',
        'class_id',
        'stream_id',
        'stream_key',
        'session',
        'register_date',
        'recorded_by',
    ];

    protected $casts = [
        'register_date' => 'date',
        'stream_key' => 'integer',
    ];

    protected static function booted()
    {
        static::addGlobalScope(new SchoolScope);

        static::saving(function (AttendanceRegister $register) {
            $register->stream_key = (int) ($register->stream_id ?: 0);
            if (auth()->check() && ! $register->school_id) {
                $register->school_id = auth()->user()->school_id;
            }
        });
    }

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(Classes::class, 'class_id');
    }

    public function stream(): BelongsTo
    {
        return $this->belongsTo(Stream::class);
    }

    public function term(): BelongsTo
    {
        return $this->belongsTo(Term::class);
    }

    public function marks(): HasMany
    {
        return $this->hasMany(AttendanceMark::class);
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
