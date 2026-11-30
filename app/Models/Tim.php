<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tim extends Model
{
    protected $table = 'tim';

    protected $fillable = [
        'nama_tim',
        'asal_daerah',
        'singkatan',
    ];

    public function pertandinganSebagaiTimA(): HasMany
    {
        return $this->hasMany(Pertandingan::class, 'tim_a_id');
    }

    public function pertandinganSebagaiTimB(): HasMany
    {
        return $this->hasMany(Pertandingan::class, 'tim_b_id');
    }
}
