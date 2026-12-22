<?php

namespace App\Http\Controllers\Pendamping;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\ServiceRequest;
use App\Models\Visit;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        $ownVisitIds = Visit::query()
            ->whereHas('patient.caregivers', fn ($query) => $query->where('users.id', $user->id))
            ->select('visits.id');

        $unreadCount = Message::query()
            ->whereIn('messages.visit_id', $ownVisitIds)
            ->unreadFor($user)
            ->count();

        $patientCount = $user->patients()->count();
        $profileCount = $user->patients()->whereHas('communicationProfile')->count();

        $scheduledCount = Visit::query()
            ->whereHas('patient.caregivers', fn ($query) => $query->where('users.id', $user->id))
            ->where('status', Visit::STATUS_TERJADWAL)
            ->count();

        $serviceRequestCount = ServiceRequest::query()
            ->whereHas('visit.patient.caregivers', fn ($query) => $query->where('users.id', $user->id))
            ->where('status', '!=', ServiceRequest::STATUS_DIBATALKAN)
            ->count();

        $upcomingVisits = Visit::query()
            ->whereHas('patient.caregivers', fn ($query) => $query->where('users.id', $user->id))
            ->where('status', Visit::STATUS_TERJADWAL)
            ->withUnreadFor($user)
            ->with(['patient.communicationProfile', 'hospital', 'serviceRequests'])
            ->orderBy('scheduled_at')
            ->limit(3)
            ->get();

        return view('pendamping.dashboard', [
            'unreadCount' => $unreadCount,
            'patientCount' => $patientCount,
            'profileCount' => $profileCount,
            'scheduledCount' => $scheduledCount,
            'serviceRequestCount' => $serviceRequestCount,
            'upcomingVisits' => $upcomingVisits,
        ]);
    }
}
