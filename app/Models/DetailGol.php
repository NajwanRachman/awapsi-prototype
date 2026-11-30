<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailGol extends Model
{
    protected $table = 'detail_gol';

    protected $fillable = [
        'laporan_wasit_id',
        'tim_id',
        'nama_pencetak_gol',
        'menit',
        'detik',
        'jenis_gol',
    ];

    public function laporanWasit(): BelongsTo
    {
        return $this->belongsTo(LaporanWasit::class);
    }

    public function tim(): BelongsTo
    {
        return $this->belongsTo(Tim::class);
    }
}
