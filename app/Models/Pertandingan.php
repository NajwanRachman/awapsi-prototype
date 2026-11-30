<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pertandingan extends Model
{
    protected $table = 'pertandingan';

    protected $fillable = [
        'kompetisi_id',
        'stadion_id',
        'tim_a_id',
        'tim_b_id',
        'nomor_pertandingan',
        'grup',
        'tanggal_pertandingan',
        'jam_kick_off',
        'estimasi_selesai',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pertandingan' => 'date',
        ];
    }

    public function kompetisi(): BelongsTo
    {
        return $this->belongsTo(Kompetisi::class);
    }

    public function stadion(): BelongsTo
    {
        return $this->belongsTo(Stadion::class);
    }

    public function timA(): BelongsTo
    {
        return $this->belongsTo(Tim::class, 'tim_a_id');
    }

    public function timB(): BelongsTo
    {
        return $this->belongsTo(Tim::class, 'tim_b_id');
    }

    public function penugasan(): HasMany
    {
        return $this->hasMany(Penugasan::class);
    }

    public function laporanWasit(): HasMany
    {
        return $this->hasMany(LaporanWasit::class);
    }

    public function laporanKhusus(): HasMany
    {
        return $this->hasMany(LaporanKhusus::class);
    }

    public function getTajukAttribute(): string
    {
        return ($this->timA?->nama_tim ?? 'Tim A') . ' vs ' . ($this->timB?->nama_tim ?? 'Tim B');
    }
}
