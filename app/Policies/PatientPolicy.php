<?php

namespace App\Policies;

use App\Models\Patient;
use App\Models\User;

class PatientPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role === 'pendamping';
    }

    public function view(User $user, Patient $patient): bool
    {
        return $this->isLinkedCaregiver($user, $patient);
    }

    public function create(User $user): bool
    {
        return $user->role === 'pendamping';
    }

    public function update(User $user, Patient $patient): bool
    {
        return $this->isLinkedCaregiver($user, $patient);
    }

    public function delete(User $user, Patient $patient): bool
    {
        return $this->isLinkedCaregiver($user, $patient);
    }

    private function isLinkedCaregiver(User $user, Patient $patient): bool
    {
        return $user->role === 'pendamping'
            && $patient->caregivers()->where('users.id', $user->id)->exists();
    }
}
