<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FotoMatchSummary extends Model
{
    protected $table = 'foto_match_summary';

    protected $fillable = [
        'laporan_wasit_id',
        'nama_file',
        'path_file',
        'ukuran_file',
    ];

    public function laporanWasit(): BelongsTo
    {
        return $this->belongsTo(LaporanWasit::class);
    }
}
