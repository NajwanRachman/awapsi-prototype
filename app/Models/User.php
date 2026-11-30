<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'status_akun'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isKetua(): bool
    {
        return $this->role === 'ketua';
    }

    public function isManager(): bool
    {
        return $this->role === 'manager';
    }

    public function isWasit(): bool
    {
        return $this->role === 'wasit';
    }

    public function isAktif(): bool
    {
        return $this->status_akun === 'aktif';
    }

    public function wasit(): HasOne
    {
        return $this->hasOne(Wasit::class);
    }

    public function suratTugasDibuat(): HasMany
    {
        return $this->hasMany(SuratTugas::class, 'created_by');
    }

    public function verifikasiSurat(): HasMany
    {
        return $this->hasMany(VerifikasiSurat::class, 'verified_by');
    }

    public function laporanKhusus(): HasMany
    {
        return $this->hasMany(LaporanKhusus::class);
    }
}
