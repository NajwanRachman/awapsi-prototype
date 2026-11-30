<?php

namespace App\Policies;

use App\Models\SuratTugas;
use App\Models\User;

class SuratTugasPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['ketua', 'manager'], true);
    }

    public function view(User $user, SuratTugas $suratTugas): bool
    {
        if (in_array($user->role, ['ketua', 'manager'], true)) {
            return true;
        }

        if ($user->isWasit() && $suratTugas->status_surat === 'Terbit') {
            $wasitId = $user->wasit?->id;
            return $wasitId ? $suratTugas->penugasan()->where('wasit_id', $wasitId)->exists() : false;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->isManager();
    }

    public function update(User $user, SuratTugas $suratTugas): bool
    {
        return $user->isManager() && $suratTugas->bisaDiubah();
    }

    public function delete(User $user, SuratTugas $suratTugas): bool
    {
        return $user->isManager() && $suratTugas->bisaDihapus();
    }

    public function submit(User $user, SuratTugas $suratTugas): bool
    {
        return $user->isManager() && $suratTugas->bisaDiajukan();
    }

    public function verify(User $user, SuratTugas $suratTugas): bool
    {
        return $user->isKetua() && $suratTugas->bisaDiverifikasi();
    }

    public function publish(User $user, SuratTugas $suratTugas): bool
    {
        return $user->isManager() && $suratTugas->bisaDiterbitkan();
    }

    public function download(User $user, SuratTugas $suratTugas): bool
    {
        return $suratTugas->status_surat === 'Terbit' && $this->view($user, $suratTugas);
    }
}
