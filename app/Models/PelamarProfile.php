<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PelamarProfile extends Model
{
    protected $table = 'pelamar_profiles';

    protected $fillable = [
        'user_id',
        'alamat',
        'kota',
        'pendidikan_terakhir',
        'portfolio_url',
        'cv_url',
        'foto_path',
        'hobi',
        'pengalaman_organisasi',
        'pengalaman_pkl',
        
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}