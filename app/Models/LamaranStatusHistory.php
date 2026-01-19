<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LamaranStatusHistory extends Model
{
    protected $table = 'lamaran_status_histories';

    protected $fillable = [
        'lamaran_id',
        'from_status',
        'to_status',
        'note',
        'changed_by',
    ];

    public function lamaran(): BelongsTo
    {
        return $this->belongsTo(Lamaran::class, 'lamaran_id');
    }

    public function changer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'changed_by');
    }
}
