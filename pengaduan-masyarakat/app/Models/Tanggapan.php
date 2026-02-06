<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Tanggapan extends Model
{
    protected $fillable = [
        'pengaduan_id',
        'admin_id',
        'isi_tanggapan',
    ];

    /**
     * Get the pengaduan that this tanggapan belongs to.
     *
     * @return BelongsTo
     */
    public function pengaduan(): BelongsTo
    {
        return $this->belongsTo(Pengaduan::class);
    }

    /**
     * Get the admin/petugas that created this tanggapan.
     *
     * @return BelongsTo
     */
    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
