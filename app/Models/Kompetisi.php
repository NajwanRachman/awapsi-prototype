<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kompetisi extends Model
{
    protected $table = 'kompetisi';

    protected $fillable = [
        'nama_kompetisi',
        'musim',
        'tingkat',
        'status',
    ];

    public function pertandingan(): HasMany
    {
        return $this->hasMany(Pertandingan::class);
    }
}
