<?php

namespace App\Policies;

use App\Models\ServiceRequest;
use App\Models\User;
use App\Models\Visit;

class ServiceRequestPolicy
{
    public function create(User $user, Visit $visit): bool
    {
        return $user->role === 'pendamping'
            && $user->patients()->where('patients.id', $visit->patient_id)->exists()
            && $visit->canBeModifiedByCaregiver();
    }

    public function cancel(User $user, ServiceRequest $serviceRequest): bool
    {
        return $user->role === 'pendamping'
            && $user->patients()->where('patients.id', $serviceRequest->visit->patient_id)->exists()
            && $serviceRequest->canBeCancelledByCaregiver();
    }
}
