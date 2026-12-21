<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SuratTugas extends Model
{
    public const DEFAULT_DASAR = 'AWAPSI / PSSI Kabupaten Bandung merupakan organisasi yang berwenang mengelola penugasan perangkat pertandingan sepakbola di Kabupaten Bandung guna meningkatkan prestasi dan tata kelola administrasi yang berkualitas.';

    public const DEFAULT_MEMPERHATIKAN = "1. Statuta PSSI Edisi Tahun 2025.\n2. Peraturan Organisasi PSSI Edisi Tahun 2025.";

    protected $table = 'surat_tugas';

    protected $fillable = [
        'created_by',
        'nomor_surat',
        'dasar',
        'memperhatikan',
        'nama_pertandingan',
        'tanggal_mulai',
        'tanggal_selesai',
        'tanggal_pembuatan',
        'tanggal_penetapan',
        'tanggal_terbit',
        'tempat_penugasan',
        'tujuan_penugasan',
        'nama_penandatangan',
        'nama_sekretaris',
        'file_surat',
        'status_surat',
        'pernah_diajukan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
            'tanggal_pembuatan' => 'date',
            'tanggal_penetapan' => 'date',
            'tanggal_terbit' => 'date',
            'pernah_diajukan' => 'boolean',
        ];
    }

    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function verifikasi(): HasMany
    {
        return $this->hasMany(VerifikasiSurat::class)->orderByDesc('tanggal_verifikasi');
    }

    public function penugasan(): HasMany
    {
        return $this->hasMany(Penugasan::class);
    }

    public function laporanKhusus(): HasMany
    {
        return $this->hasMany(LaporanKhusus::class);
    }

    public function bisaDiubah(): bool
    {
        return in_array($this->status_surat, ['Draft', 'Perlu Revisi'], true);
    }

    public function bisaDihapus(): bool
    {
        return $this->status_surat === 'Draft' && ! $this->pernah_diajukan;
    }

    public function bisaDiajukan(): bool
    {
        return in_array($this->status_surat, ['Draft', 'Perlu Revisi'], true);
    }

    public function bisaDiverifikasi(): bool
    {
        return $this->status_surat === 'Diajukan';
    }

    public function bisaDiterbitkan(): bool
    {
        return $this->status_surat === 'Disetujui';
    }
}
