<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Chat extends Model
{
    protected $fillable = [
        'lamaran_id',
        'pelamar_id',
        'perusahaan_id',
    ];

    public function lamaran()
    {
        return $this->belongsTo(Lamaran::class);
    }

    public function messages()
    {
        return $this->hasMany(ChatMessage::class);
    }

    public function perusahaan()
    {
        return $this->belongsTo(Perusahaan::class);
    }

    public function pelamar()
    {
        return $this->belongsTo(User::class, 'pelamar_id');
    }
}