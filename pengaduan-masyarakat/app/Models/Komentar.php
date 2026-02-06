<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Komentar extends Model
{
    protected $fillable = [
        'berita_id',
        'user_id',
        'parent_id',
        'isi_komentar',
    ];

    public function berita(): BelongsTo
    {
        return $this->belongsTo(Berita::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get parent komentar untuk replies
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Komentar::class, 'parent_id');
    }

    /**
     * Get replies dari komentar ini
     */
    public function replies(): HasMany
    {
        return $this->hasMany(Komentar::class, 'parent_id');
    }

    /**
     * Get votes untuk komentar ini
     */
    public function votes(): HasMany
    {
        return $this->hasMany(KomentarVote::class);
    }

    /**
     * Get jumlah likes
     */
    public function getLikesCountAttribute(): int
    {
        return $this->votes()->where('tipe', 'like')->count();
    }

    /**
     * Get jumlah dislikes
     */
    public function getDislikesCountAttribute(): int
    {
        return $this->votes()->where('tipe', 'dislike')->count();
    }

    /**
     * Check apakah user sudah like/dislike
     */
    public function getUserVoteAttribute()
    {
        if (!auth()->check()) {
            return null;
        }
        
        return $this->votes()->where('user_id', auth()->id())->first();
    }
}

