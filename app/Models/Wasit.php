<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Wasit extends Model
{
    protected $table = 'wasit';

    protected $fillable = [
        'user_id',
        'nomor_lisensi',
        'jenjang',
        'no_telepon',
        'alamat',
        'tanggal_lahir',
        'status_ketersediaan',
        'catatan_ketersediaan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function penugasan(): HasMany
    {
        return $this->hasMany(Penugasan::class);
    }

    public function laporanWasit(): HasMany
    {
        return $this->hasMany(LaporanWasit::class);
    }

    public function pernahDitugaskan(): bool
    {
        return $this->penugasan()->exists();
    }
}
