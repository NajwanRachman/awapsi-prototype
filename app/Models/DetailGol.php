<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailGol extends Model
{
    protected $table = 'detail_gol';

    protected $fillable = [
        'laporan_wasit_id',
        'nama_tim',
        'nama_pencetak_gol',
        'menit',
        'detik',
        'jenis_gol',
    ];

    public function laporanWasit(): BelongsTo
    {
        return $this->belongsTo(LaporanWasit::class);
    }

    public function getNamaTimTampilAttribute(): string
    {
        return $this->nama_tim ?: '-';
    }
}
