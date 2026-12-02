<?php

namespace App\Models;

use App\Core\Modules\ModuleRegistry;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Schools extends Model
{
    use HasFactory;

    
    protected $table = 'schools';

    protected $fillable = [
        'school_name',
        'email',
        'phone',
        'address',
        'logo_path',
        'subscription_status',
    ];

    public function hasModule(string $slug): bool
    {
        return ModuleRegistry::schoolHas((int) $this->id, $slug);
    }

    public function logoUrl(): ?string
    {
        if (! $this->logo_path || ! Storage::disk('public')->exists($this->logo_path)) {
            return null;
        }

        return Storage::disk('public')->url($this->logo_path);
    }

    public function logoDataUri(): ?string
    {
        if (! $this->logo_path || ! Storage::disk('public')->exists($this->logo_path)) {
            return null;
        }

        $mime = Storage::disk('public')->mimeType($this->logo_path) ?: 'image/png';

        return 'data:'.$mime.';base64,'.base64_encode(Storage::disk('public')->get($this->logo_path));
    }


    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function teachers()
    {
        return $this->hasMany(Teacher::class, 'school_id');
    }

    public function students()
    {
        return $this->hasMany(Student::class);
    }


    public function feePayments()
    {
        return $this->hasMany(FeePayment::class);
    }
}
