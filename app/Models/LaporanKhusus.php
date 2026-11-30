<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LaporanKhusus extends Model
{
    protected $table = 'laporan_khusus';

    protected $fillable = [
        'user_id',
        'penugasan_id',
        'pertandingan_id',
        'jenis_kejadian',
        'tanggal_laporan',
        'kronologi',
        'tindakan',
        'status_laporan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_laporan' => 'date',
        ];
    }

    public function pelapor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function penugasan(): BelongsTo
    {
        return $this->belongsTo(Penugasan::class);
    }

    public function pertandingan(): BelongsTo
    {
        return $this->belongsTo(Pertandingan::class);
    }

    public function lampiran(): HasMany
    {
        return $this->hasMany(LampiranLaporan::class);
    }
}
