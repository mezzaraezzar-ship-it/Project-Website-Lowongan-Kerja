<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lowongan extends Model
{
    protected $table = 'lowongans';

    protected $fillable = [
        'perusahaan_id',
        'judul',
        'slug',
        'deskripsi',
        'kualifikasi',
        'tipe_kerja',
        'tipe_lokasi',
        'lokasi',
        'gaji_min',
        'gaji_max',
        'deadline',
        'status',
        'published_at',
    ];

    protected $casts = [
        'deadline' => 'date',
        'published_at' => 'datetime',
        'gaji_min' => 'integer',
        'gaji_max' => 'integer',
    ];

    public function perusahaan(): BelongsTo
    {
        return $this->belongsTo(Perusahaan::class, 'perusahaan_id');
    }

    public function lamarans(): HasMany
    {
        return $this->hasMany(Lamaran::class, 'lowongan_id');
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'category_lowongan', 'lowongan_id', 'category_id')
            ->withTimestamps();
    }

    public function savedByUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, "saved_lowongans", "lowongan_id", "user_id")
            ->withTimestamps();
    }

}
