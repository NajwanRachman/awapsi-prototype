<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LaporanWasit extends Model
{
    protected $table = 'laporan_wasit';

    protected $fillable = [
        'penugasan_id',
        'wasit_id',
        'asisten_wasit_1',
        'asisten_wasit_2',
        'wasit_pengganti',
        'nama_tim_a',
        'nama_tim_b',
        'reviewed_by',
        'skor_babak_pertama_a',
        'skor_babak_pertama_b',
        'skor_babak_kedua_a',
        'skor_babak_kedua_b',
        'skor_extra_time_a',
        'skor_extra_time_b',
        'skor_penalty_a',
        'skor_penalty_b',
        'skor_akhir_a',
        'skor_akhir_b',
        'tambahan_waktu_babak_1',
        'tambahan_waktu_babak_2',
        'sikap_pemain_a',
        'sikap_pemain_b',
        'sikap_penonton',
        'kejadian',
        'status_laporan',
        'catatan_revisi',
        'tanggal_pengiriman',
        'tanggal_dokumentasi',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pengiriman' => 'datetime',
            'tanggal_dokumentasi' => 'datetime',
        ];
    }

    public function penugasan(): BelongsTo
    {
        return $this->belongsTo(Penugasan::class);
    }

    public function wasit(): BelongsTo
    {
        return $this->belongsTo(Wasit::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function detailGol(): HasMany
    {
        return $this->hasMany(DetailGol::class)->orderBy('menit');
    }

    public function kartuPertandingan(): HasMany
    {
        return $this->hasMany(KartuPertandingan::class)->orderBy('menit');
    }

    public function fotoBukti(): HasMany
    {
        return $this->hasMany(FotoMatchSummary::class);
    }

    public function bisaDiubahWasit(): bool
    {
        return in_array($this->status_laporan, ['Draft', 'Perlu Revisi'], true);
    }

    public function bisaDitinjauManager(): bool
    {
        return $this->status_laporan === 'Terkirim';
    }

    public function getNamaPertandinganAttribute(): string
    {
        return $this->penugasan?->suratTugas?->nama_pertandingan
            ?? $this->penugasan?->nama_kegiatan
            ?? '-';
    }

    public function getKompetisiTampilAttribute(): string
    {
        return $this->penugasan?->suratTugas?->nama_pertandingan ?? '-';
    }

    public function getTanggalPertandinganTampilAttribute(): string
    {
        return $this->penugasan?->tanggal_kegiatan ?? '-';
    }

    public function getLokasiPertandinganTampilAttribute(): string
    {
        return $this->penugasan?->lokasi_kegiatan ?? '-';
    }

    public function getNamaTimATampilAttribute(): string
    {
        return $this->nama_tim_a ?: 'Tim Tuan Rumah';
    }

    public function getNamaTimBTampilAttribute(): string
    {
        return $this->nama_tim_b ?: 'Tim Tamu';
    }

    public function getNomorReferensiAttribute(): string
    {
        return $this->penugasan?->suratTugas?->nomor_surat ?? ('MS-' . $this->id);
    }
}
