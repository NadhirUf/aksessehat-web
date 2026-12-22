<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Visit;

class VisitPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role === 'pendamping';
    }

    public function create(User $user): bool
    {
        return $user->role === 'pendamping';
    }

    public function view(User $user, Visit $visit): bool
    {
        return $this->isLinkedCaregiver($user, $visit);
    }

    public function update(User $user, Visit $visit): bool
    {
        return $this->isLinkedCaregiver($user, $visit)
            && $visit->canBeModifiedByCaregiver();
    }

    public function cancel(User $user, Visit $visit): bool
    {
        return $this->isLinkedCaregiver($user, $visit)
            && $visit->canBeModifiedByCaregiver();
    }

    public function delete(User $user, Visit $visit): bool
    {
        return $this->isLinkedCaregiver($user, $visit)
            && $visit->status === Visit::STATUS_DIBATALKAN;
    }

    public function sendMessage(User $user, Visit $visit): bool
    {
        return $this->isLinkedCaregiver($user, $visit)
            && $visit->canBeModifiedByCaregiver();
    }

    private function isLinkedCaregiver(User $user, Visit $visit): bool
    {
        return $user->role === 'pendamping'
            && $user->patients()->where('patients.id', $visit->patient_id)->exists();
    }
}
