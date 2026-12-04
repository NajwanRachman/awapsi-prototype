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
        'surat_tugas_id',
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

    public function suratTugas(): BelongsTo
    {
        return $this->belongsTo(SuratTugas::class);
    }

    public function lampiran(): HasMany
    {
        return $this->hasMany(LampiranLaporan::class);
    }

    public function getNamaPertandinganAttribute(): string
    {
        return $this->suratTugas?->nama_pertandingan
            ?? $this->suratTugas?->tujuan_penugasan
            ?? '-';
    }

    public function getTanggalPertandinganTampilAttribute(): string
    {
        if (! $this->suratTugas?->tanggal_mulai) {
            return '-';
        }

        if ($this->suratTugas->tanggal_selesai && ! $this->suratTugas->tanggal_mulai->isSameDay($this->suratTugas->tanggal_selesai)) {
            return $this->suratTugas->tanggal_mulai->format('d M Y') . ' – ' . $this->suratTugas->tanggal_selesai->format('d M Y');
        }

        return $this->suratTugas->tanggal_mulai->format('d M Y');
    }

    public function getLokasiPertandinganTampilAttribute(): string
    {
        return $this->suratTugas?->tempat_penugasan ?? '-';
    }
}
