<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pengaduan extends Model
{
    protected $fillable = [
        'user_id',
        'judul',
        'isi',
        'foto',
        'status',
    ];

    /**
     * Get the user that made the pengaduan.
     *
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the tanggapan for the pengaduan.
     *
     * @return HasOne
     */
    public function tanggapan(): HasOne
    {
        return $this->hasOne(Tanggapan::class);
    }
}
