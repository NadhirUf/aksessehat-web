<?php

namespace App\Policies\Pasien;

use App\Models\User;
use App\Models\Visit;

class VisitPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role === 'pasien';
    }

    public function view(User $user, Visit $visit): bool
    {
        return $this->ownsVisit($user, $visit);
    }

    public function sendMessage(User $user, Visit $visit): bool
    {
        return $this->ownsVisit($user, $visit)
            && $visit->status === Visit::STATUS_TERJADWAL;
    }

    private function ownsVisit(User $user, Visit $visit): bool
    {
        if ($user->role !== 'pasien') {
            return false;
        }

        $visit->loadMissing('patient');

        return $visit->patient !== null
            && $visit->patient->user_id !== null
            && (int) $visit->patient->user_id === (int) $user->id;
    }
}
