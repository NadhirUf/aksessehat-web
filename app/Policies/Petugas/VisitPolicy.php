<?php

namespace App\Policies\Petugas;

use App\Models\User;
use App\Models\Visit;

class VisitPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role === 'petugas';
    }

    public function view(User $user, Visit $visit): bool
    {
        return $this->belongsToStaffHospital($user, $visit);
    }

    public function manageQueue(User $user, Visit $visit): bool
    {
        return $this->belongsToStaffHospital($user, $visit)
            && $visit->status === Visit::STATUS_TERJADWAL;
    }

    public function complete(User $user, Visit $visit): bool
    {
        return $this->belongsToStaffHospital($user, $visit)
            && $visit->status === Visit::STATUS_TERJADWAL;
    }

    public function sendMessage(User $user, Visit $visit): bool
    {
        return $this->belongsToStaffHospital($user, $visit)
            && $visit->status === Visit::STATUS_TERJADWAL;
    }

    private function belongsToStaffHospital(User $user, Visit $visit): bool
    {
        return $user->role === 'petugas'
            && $user->hospital_id !== null
            && (int) $visit->hospital_id === (int) $user->hospital_id;
    }
}
