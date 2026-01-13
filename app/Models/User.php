<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_approved' => 'boolean',
        ];
    }

     public function isPengunjung(): bool
    {
        return $this->role === 'pengunjung';
    }

    public function isPenyediaWisata(): bool
    {
        return $this->role === 'penyedia_wisata';
    }

    public function isPenyediaPenginapan(): bool
    {
        return $this->role === 'penyedia_penginapan';
    }

    public function isTourGuide(): bool
    {
        return $this->role === 'tour_guide';
    }

    /* RELATIONS */
    public function wisatas()
    {
        return $this->hasMany(Wisata::class);
    }

    public function penginapans()
    {
        return $this->hasMany(Penginapan::class);
    }

    public function tourGuides()
    {
        return $this->hasMany(TourGuide::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}
