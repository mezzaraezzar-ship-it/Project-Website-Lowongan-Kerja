<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Category extends Model
{
    protected $table = 'categories';

    protected $fillable = [
        'name',
        'slug',
    ];

    public function lowongans(): BelongsToMany
    {
        return $this->belongsToMany(Lowongan::class, 'category_lowongan', 'category_id', 'lowongan_id')
            ->withTimestamps();
    }
}
