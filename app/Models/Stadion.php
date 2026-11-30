<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Stadion extends Model
{
    protected $table = 'stadion';

    protected $fillable = [
        'nama_stadion',
        'alamat',
        'kecamatan',
        'kapasitas',
    ];

    public function pertandingan(): HasMany
    {
        return $this->hasMany(Pertandingan::class);
    }
}
