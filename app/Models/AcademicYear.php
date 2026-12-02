<?php

namespace App\Models;

use App\Models\Scopes\SchoolScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class AcademicYear extends Model
{
    use HasFactory;

    public const STATUS_PLANNED = 'planned';
    public const STATUS_ACTIVE = 'active';
    public const STATUS_CLOSED = 'closed';

    protected $fillable = [
        'school_id',
        'name',
        'is_current',
        'status',
        'closed_at',
        'start_date',
        'end_date',
    ];

    protected $casts = [
        'is_current' => 'boolean',
        'start_date' => 'date',
        'end_date' => 'date',
        'closed_at' => 'datetime',
    ];

    protected static function booted()
    {
        static::addGlobalScope(new SchoolScope);
    }

    public function school()
    {
        return $this->belongsTo(Schools::class, 'school_id');
    }

    public function terms()
    {
        return $this->hasMany(Term::class)->orderBy('term_number');
    }

    public function calendars()
    {
        return $this->hasMany(AcademicCalendar::class);
    }

    public function scopeCurrent($query)
    {
        return $query->where('is_current', true);
    }

    public function scopeOpen($query)
    {
        return $query->whereIn('status', [self::STATUS_PLANNED, self::STATUS_ACTIVE]);
    }

    public static function current()
    {
        return self::where('is_current', true)->first();
    }

    public function isClosed(): bool
    {
        return $this->status === self::STATUS_CLOSED;
    }

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE || $this->is_current;
    }

    public function canBeEdited(): bool
    {
        return ! $this->isClosed();
    }

    public function activate(): void
    {
        DB::transaction(function () {
            static::where('school_id', $this->school_id)
                ->where('id', '!=', $this->id)
                ->where('status', self::STATUS_ACTIVE)
                ->update([
                    'is_current' => false,
                    'status' => self::STATUS_PLANNED,
                    'closed_at' => null,
                ]);

            static::where('school_id', $this->school_id)
                ->where('id', '!=', $this->id)
                ->update(['is_current' => false]);

            $this->update([
                'is_current' => true,
                'status' => self::STATUS_ACTIVE,
                'closed_at' => null,
            ]);
        });
    }

    public function close(): void
    {
        DB::transaction(function () {
            // Deactivate terms under this year
            Term::where('academic_year_id', $this->id)->update(['active' => false]);

            $this->update([
                'is_current' => false,
                'status' => self::STATUS_CLOSED,
                'closed_at' => now(),
            ]);
        });
    }

    public function hasEnrollments(): bool
    {
        return StudentEnrollment::whereIn(
            'term_id',
            $this->terms()->pluck('id')
        )->exists();
    }

    public static function after(int $schoolId, ?self $current)
    {
        $query = self::where('school_id', $schoolId);

        if ($current?->start_date) {
            $query->where('start_date', '>', $current->start_date);
        }

        return $query->orderBy('start_date');
    }

    public static function nextAfter(int $schoolId, ?self $current): ?self
    {
        if (! $current) {
            return null;
        }

        return self::after($schoolId, $current)->first();
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_ACTIVE => 'Active',
            self::STATUS_CLOSED => 'Closed',
            default => 'Planned',
        };
    }
}
