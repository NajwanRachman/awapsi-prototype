<?php

namespace App\Policies;

use App\Models\LaporanWasit;
use App\Models\User;

class LaporanWasitPolicy
{
    public function view(User $user, LaporanWasit $laporanWasit): bool
    {
        if (in_array($user->role, ['ketua', 'manager'], true)) {
            return true;
        }

        return $user->isWasit() && $laporanWasit->wasit_id === $user->wasit?->id;
    }

    public function update(User $user, LaporanWasit $laporanWasit): bool
    {
        return $user->isWasit()
            && $laporanWasit->wasit_id === $user->wasit?->id
            && $laporanWasit->penugasan?->peran_wasit === 'Wasit Utama'
            && $laporanWasit->bisaDiubahWasit();
    }

    public function review(User $user, LaporanWasit $laporanWasit): bool
    {
        return $user->isManager() && $laporanWasit->bisaDitinjauManager();
    }
}
