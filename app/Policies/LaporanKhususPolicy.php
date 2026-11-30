<?php

namespace App\Policies;

use App\Models\LaporanKhusus;
use App\Models\User;

class LaporanKhususPolicy
{
    public function view(User $user, LaporanKhusus $laporanKhusus): bool
    {
        if (in_array($user->role, ['ketua', 'manager'], true)) {
            return true;
        }

        return $user->isWasit() && $laporanKhusus->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return in_array($user->role, ['wasit', 'manager'], true);
    }

    public function updateStatus(User $user, LaporanKhusus $laporanKhusus): bool
    {
        return in_array($user->role, ['ketua', 'manager'], true);
    }
}
