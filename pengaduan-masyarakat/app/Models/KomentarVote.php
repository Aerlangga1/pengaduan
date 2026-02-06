<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KomentarVote extends Model
{
    protected $table = 'komentar_votes';

    protected $fillable = [
        'komentar_id',
        'user_id',
        'tipe',
    ];

    public function komentar(): BelongsTo
    {
        return $this->belongsTo(Komentar::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
