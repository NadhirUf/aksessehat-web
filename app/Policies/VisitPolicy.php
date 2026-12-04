<?php

namespace App\Policies;

use App\Models\Patient;
use App\Models\User;
use App\Models\Visit;

class VisitPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role === 'pendamping';
    }

    public function view(User $user, Visit $visit): bool
    {
        return $this->isLinkedPatient($user, $visit->patient);
    }

    public function create(User $user, ?Patient $patient = null): bool
    {
        if ($user->role !== 'pendamping') {
            return false;
        }

        if ($patient === null) {
            return true;
        }

        return $this->isLinkedPatient($user, $patient);
    }

    /** Pendamping tidak boleh mengubah status kunjungan; hanya bagian petugas. */
    public function update(User $user, Visit $visit): bool
    {
        return false;
    }

    public function delete(User $user, Visit $visit): bool
    {
        return false;
    }

    /** Hanya pendamping yang terhubung lewat caregiver_links. */
    private function isLinkedPatient(User $user, ?Patient $patient): bool
    {
        return $user->role === 'pendamping'
            && $patient !== null
            && $patient->caregivers()->where('users.id', $user->id)->exists();
    }
}
