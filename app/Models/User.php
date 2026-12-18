<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements FilamentUser
{
    use HasApiTokens, HasFactory, Notifiable;

    public const ROLE_ADMIN = 'admin';

    public const ROLE_CUSTOMER = 'customer';

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function kehalian(): HasMany
    {
        return $this->hasMany(Keahlian::class, 'created_by');
    }

    public function facilities(): HasMany
    {
        return $this->hasMany(Facility::class, 'created_by');
    }

    public function berita(): HasMany
    {
        return $this->hasMany(Berita::class, 'created_by');
    }

    public function prestasi(): HasMany
    {
        return $this->hasMany(Prestasi::class, 'created_by');
    }

    public function admissions(): HasMany
    {
        return $this->hasMany(Admission::class, 'created_by');
    }

    public function galleryItems(): HasMany
    {
        return $this->hasMany(GalleryItem::class, 'created_by');
    }

    public function extracurricularEntries(): HasMany
    {
        return $this->hasMany(ExtracurricularEntry::class, 'created_by');
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return $panel->getId() === 'admin' && $this->role === self::ROLE_ADMIN;
    }
}
