<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Penugasan extends Model
{
    protected $table = 'penugasan';

    protected $fillable = [
        'surat_tugas_id',
        'wasit_id',
        'peran_wasit',
    ];

    public function suratTugas(): BelongsTo
    {
        return $this->belongsTo(SuratTugas::class);
    }

    public function wasit(): BelongsTo
    {
        return $this->belongsTo(Wasit::class);
    }

    public function laporanWasit(): HasOne
    {
        return $this->hasOne(LaporanWasit::class);
    }

    public function getNamaKegiatanAttribute(): string
    {
        return $this->suratTugas?->nama_pertandingan
            ?? $this->suratTugas?->tujuan_penugasan
            ?? '-';
    }

    public function getTanggalKegiatanAttribute(): string
    {
        if (! $this->suratTugas?->tanggal_mulai) {
            return '-';
        }

        if ($this->suratTugas->tanggal_selesai && ! $this->suratTugas->tanggal_mulai->isSameDay($this->suratTugas->tanggal_selesai)) {
            return $this->suratTugas->tanggal_mulai->format('d M Y') . ' – ' . $this->suratTugas->tanggal_selesai->format('d M Y');
        }

        return $this->suratTugas->tanggal_mulai->format('d M Y');
    }

    public function getLokasiKegiatanAttribute(): string
    {
        return $this->suratTugas?->tempat_penugasan ?? '-';
    }
}
