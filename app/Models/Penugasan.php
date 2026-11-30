<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Penugasan extends Model
{
    protected $table = 'penugasan';

    protected $fillable = [
        'surat_tugas_id',
        'pertandingan_id',
        'wasit_id',
        'peran_wasit',
    ];

    public function suratTugas(): BelongsTo
    {
        return $this->belongsTo(SuratTugas::class);
    }

    public function pertandingan(): BelongsTo
    {
        return $this->belongsTo(Pertandingan::class);
    }

    public function wasit(): BelongsTo
    {
        return $this->belongsTo(Wasit::class);
    }

    public function laporanWasit(): HasOne
    {
        return $this->hasOne(LaporanWasit::class);
    }

    public function laporanKhusus(): HasMany
    {
        return $this->hasMany(LaporanKhusus::class);
    }

    public function getNamaKegiatanAttribute(): string
    {
        return $this->pertandingan?->tajuk
            ?? $this->suratTugas?->nama_pertandingan
            ?? $this->suratTugas?->tujuan_penugasan
            ?? '-';
    }

    public function getTanggalKegiatanAttribute(): string
    {
        if ($this->pertandingan?->tanggal_pertandingan) {
            return $this->pertandingan->tanggal_pertandingan->format('d M Y');
        }
        if ($this->suratTugas?->tanggal_mulai) {
            return $this->suratTugas->tanggal_mulai->format('d M Y');
        }

        return '-';
    }

    public function getLokasiKegiatanAttribute(): string
    {
        return $this->pertandingan?->stadion?->nama_stadion
            ?? $this->suratTugas?->tempat_penugasan
            ?? '-';
    }
}
