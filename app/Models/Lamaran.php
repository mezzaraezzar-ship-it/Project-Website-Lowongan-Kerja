<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lamaran extends Model
{
    protected $table = 'lamarans';

    protected $fillable = [
        'lowongan_id',
        'pelamar_id',
        'cv_path',
        'surat_lamaran_path',
        'status',
        'company_note',
        'decided_at',
    ];

    protected $casts = [
        'decided_at' => 'datetime',
    ];

    public function lowongan(): BelongsTo
    {
        return $this->belongsTo(Lowongan::class, 'lowongan_id');
    }

    public function pelamar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pelamar_id');
    }

    public function histories(): HasMany
    {
        return $this->hasMany(LamaranStatusHistory::class, 'lamaran_id');
    }

    public function chat()
    {
        return $this->hasOne(Chat::class);
    }

}