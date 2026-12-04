<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KartuPertandingan extends Model
{
    protected $table = 'kartu_pertandingan';

    protected $fillable = [
        'laporan_wasit_id',
        'nama_tim',
        'nama_pemain',
        'nomor_punggung',
        'jenis_kartu',
        'menit',
        'alasan',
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
