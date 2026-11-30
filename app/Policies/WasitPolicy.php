<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Wasit;

class WasitPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['ketua', 'manager'], true);
    }

    public function view(User $user, Wasit $wasit): bool
    {
        return in_array($user->role, ['ketua', 'manager'], true);
    }

    public function create(User $user): bool
    {
        return $user->isKetua();
    }

    public function update(User $user, Wasit $wasit): bool
    {
        return $user->isKetua();
    }

    public function updateKetersediaan(User $user, Wasit $wasit): bool
    {
        return $user->isKetua();
    }

    public function delete(User $user, Wasit $wasit): bool
    {
        return $user->isKetua() && ! $wasit->pernahDitugaskan();
    }
}
