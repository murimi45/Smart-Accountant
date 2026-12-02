<?php

namespace App\Models;

use App\Models\Scopes\SchoolScope;
use Illuminate\Database\Eloquent\Model;

class ReportCardSetting extends Model
{
    public const PRESENTATION_MARKS = 'marks';

    public const PRESENTATION_CBC = 'cbc';

    public const PRESENTATIONS = [
        self::PRESENTATION_MARKS => 'Marks and grades',
        self::PRESENTATION_CBC => 'CBC levels',
    ];

    public const FEE_OFF = 'off';

    public const FEE_WARN = 'warn';

    public const FEE_BLOCK_DOWNLOAD = 'block_download';

    public const FEE_BLOCK_PUBLISH = 'block_publish';

    public const FEE_POLICIES = [
        self::FEE_OFF => 'Off',
        self::FEE_WARN => 'Warn only',
        self::FEE_BLOCK_DOWNLOAD => 'Block download',
        self::FEE_BLOCK_PUBLISH => 'Block publish',
    ];

    protected $fillable = [
        'school_id',
        'presentation',
        'show_scores',
        'show_grades',
        'show_positions',
        'show_comments',
        'show_attendance',
        'show_fees',
        'fee_policy',
        'motto',
        'headteacher_name',
        'class_teacher_label',
        'headteacher_label',
    ];

    protected $casts = [
        'show_scores' => 'boolean',
        'show_grades' => 'boolean',
        'show_positions' => 'boolean',
        'show_comments' => 'boolean',
        'show_attendance' => 'boolean',
        'show_fees' => 'boolean',
    ];

    protected static function booted()
    {
        static::addGlobalScope(new SchoolScope);

        static::creating(function (ReportCardSetting $setting) {
            if (auth()->check() && ! $setting->school_id) {
                $setting->school_id = auth()->user()->school_id;
            }
        });
    }

    public function isCbc(): bool
    {
        return $this->presentation === self::PRESENTATION_CBC;
    }

    public function gradeHeading(): string
    {
        return $this->isCbc() ? 'Level' : 'Grade';
    }
}
