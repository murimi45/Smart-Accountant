<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'admin_name',
        'email',
        'password',
        'role',
        'school_id',
        'phone',
        'is_headteacher',
        'can_moderate',
        'can_publish_reports',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'two_factor_enabled' => 'boolean',
            'is_headteacher' => 'boolean',
            'can_moderate' => 'boolean',
            'can_publish_reports' => 'boolean',
        ];
    }

    public function school()
    {
        return $this->belongsTo(Schools::class);
    }

    public function teacher()
    {
        return $this->hasOne(Teacher::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isAccountant(): bool
    {
        return $this->role === 'accountant';
    }

    public function isTeacher(): bool
    {
        return $this->role === 'teacher';
    }

    public function isHrManager(): bool
    {
        return $this->role === 'hr_manager';
    }

    public function isPlatformAdmin(): bool
    {
        return $this->role === 'platform' && $this->school_id === null;
    }

    public function hasRole(string ...$roles): bool
    {
        $current = strtolower((string) $this->role);
        $allowed = array_map('strtolower', $roles);

        return in_array($current, $allowed, true);
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'superadmin';
    }

    /**
     * Finance/admin staff require 2FA. Teachers use the academic portal without forced 2FA.
     */
    public function isSensitiveRole(): bool
    {
        return in_array($this->role, ['admin', 'accountant', 'superadmin'], true);
    }

    public function canModerateResults(): bool
    {
        if ($this->isAdmin() || $this->isSuperAdmin()) {
            return true;
        }

        if ($this->is_headteacher || $this->can_moderate) {
            return true;
        }

        return (bool) $this->teacher?->canModerateResults();
    }

    public function canPublishReports(): bool
    {
        if ($this->isAdmin() || $this->isSuperAdmin()) {
            return true;
        }

        if ($this->is_headteacher || $this->can_publish_reports) {
            return true;
        }

        return (bool) $this->teacher?->canPublishReports();
    }

    /**
     * Authority to publish results and to reopen / unpublish / change the marks window.
     * Stricter than canPublishReports(): a plain admin is NOT enough. The user must be
     * flagged as headteacher or "can publish reports" (on the user or the linked teacher).
     */
    public function hasExamAuthority(): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        if ($this->is_headteacher || $this->can_publish_reports) {
            return true;
        }

        return (bool) $this->teacher?->canPublishReports();
    }

    public function displayName(): string
    {
        return $this->admin_name
            ?: $this->teacher?->full_name
            ?: $this->email;
    }


    // Set 2FA secret (encrypt for storage)
    public function setTwoFactorSecret(string $secret): void
    {
        $this->two_factor_secret = encrypt($secret);
        $this->save();
    }

    // Get decrypted secret
    public function getTwoFactorSecret(): ?string
    {
        return $this->two_factor_secret ? decrypt($this->two_factor_secret) : null;
    }

    // Set recovery codes (store JSON encrypted)
    public function setTwoFactorRecoveryCodes(array $codes): void
    {
        $this->two_factor_recovery_codes = encrypt(json_encode($codes));
        $this->save();
    }

    public function getTwoFactorRecoveryCodes(): array
    {
        if (! $this->two_factor_recovery_codes) return [];
        return json_decode(decrypt($this->two_factor_recovery_codes), true) ?? [];
    }

    public function enableTwoFactor(): void
    {
        $this->two_factor_enabled = true;
        $this->two_factor_confirmed_at = now();
        $this->save();
    }

    public function disableTwoFactor(): void
    {
        $this->two_factor_enabled = false;
        $this->two_factor_secret = null;
        $this->two_factor_recovery_codes = null;
        $this->two_factor_confirmed_at = null;
        $this->save();
    }

}
