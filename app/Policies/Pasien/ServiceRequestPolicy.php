<?php

namespace App\Policies\Pasien;

use App\Models\ServiceRequest;
use App\Models\User;
use App\Models\Visit;

class ServiceRequestPolicy
{
    public function create(User $user, Visit $visit): bool
    {
        return $this->ownsVisit($user, $visit)
            && $visit->status === Visit::STATUS_TERJADWAL;
    }

    public function update(User $user, ServiceRequest $serviceRequest): bool
    {
        return $this->canManage($user, $serviceRequest);
    }

    public function cancel(User $user, ServiceRequest $serviceRequest): bool
    {
        return $this->canManage($user, $serviceRequest);
    }

    private function canManage(User $user, ServiceRequest $serviceRequest): bool
    {
        $serviceRequest->loadMissing('visit.patient');
        $visit = $serviceRequest->visit;

        return $visit !== null
            && $this->ownsVisit($user, $visit)
            && $visit->status === Visit::STATUS_TERJADWAL
            && $serviceRequest->status === ServiceRequest::STATUS_DIMINTA;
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
