<?php

namespace App\Policies\Petugas;

use App\Models\ServiceRequest;
use App\Models\User;

class ServiceRequestPolicy
{
    public function access(User $user, ServiceRequest $serviceRequest): bool
    {
        return $user->role === 'petugas'
            && $user->hospital_id !== null
            && (int) $serviceRequest->visit->hospital_id === (int) $user->hospital_id;
    }

    public function transition(User $user, ServiceRequest $serviceRequest, string $action): bool
    {
        if (! $this->access($user, $serviceRequest)) {
            return false;
        }

        return match ($action) {
            'proses' => $serviceRequest->status === ServiceRequest::STATUS_DIMINTA,
            'selesaikan' => $serviceRequest->status === ServiceRequest::STATUS_DIPROSES,
            default => false,
        };
    }
}
