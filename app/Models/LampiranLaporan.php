<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LampiranLaporan extends Model
{
    protected $table = 'lampiran_laporan';

    protected $fillable = [
        'laporan_khusus_id',
        'nama_file',
        'path_file',
        'jenis_file',
        'ukuran_file',
    ];

    public function laporanKhusus(): BelongsTo
    {
        return $this->belongsTo(LaporanKhusus::class);
    }
}
