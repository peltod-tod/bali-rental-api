<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'nama',
        'email',
        'password',
        'role',
        'no_hp',
        'foto_profil',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'password' => 'hashed',
    ];
    
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    public function rentals()
    {
        return $this->hasMany(Rental::class, 'user_id');
    }

    public function dokumenVerifikasi()
    {
        return $this->hasOne(DokumenVerifikasi::class, 'user_id');
    }
}

