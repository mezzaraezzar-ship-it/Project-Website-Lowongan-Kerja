<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'status',
        'phone',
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
        ];
    }

    public function perusahaan(): HasOne
    {
        return $this->hasOne(Perusahaan::class, 'user_id');
    }

    public function lamarans(): HasMany
    {
        return $this->hasMany(Lamaran::class, 'pelamar_id');
    }

    public function pelamarProfile(): HasOne
    {
        return $this->hasOne(PelamarProfile::class, "user_id");
    }

    public function savedLowongans(): BelongsToMany
    {
        return $this->belongsToMany(Lowongan::class, "saved_lowongans", "user_id", "lowongan_id")
            ->withTimestamps();
    }

}
