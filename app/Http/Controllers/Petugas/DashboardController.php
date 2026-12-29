<?php

namespace App\Http\Controllers\Petugas;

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
        $hospital = $user->hospital()->withCount('visits')->first();

        if ($hospital === null) {
            return view('petugas.dashboard', [
                'hospital' => null,
                'hasHospital' => false,
                'visitCount' => 0,
                'todayScheduledCount' => 0,
                'pendingServiceRequestCount' => 0,
                'unreadCount' => 0,
                'upcomingVisits' => collect(),
            ]);
        }

        $todayScheduledCount = Visit::query()
            ->where('hospital_id', $hospital->id)
            ->where('status', Visit::STATUS_TERJADWAL)
            ->whereDate('scheduled_at', today())
            ->count();

        $pendingServiceRequestCount = ServiceRequest::query()
            ->where('status', ServiceRequest::STATUS_DIMINTA)
            ->whereHas('visit', fn ($query) => $query->where('hospital_id', $hospital->id))
            ->count();

        $unreadCount = Message::query()
            ->whereIn('messages.visit_id', Visit::query()->where('hospital_id', $hospital->id)->select('visits.id'))
            ->unreadFor($user)
            ->count();

        $upcomingVisits = Visit::query()
            ->where('hospital_id', $hospital->id)
            ->where('status', Visit::STATUS_TERJADWAL)
            ->withUnreadFor($user)
            ->with(['patient', 'hospital', 'serviceRequests'])
            ->withCount([
                'serviceRequests as pending_service_requests_count' => fn ($query) => $query->where('status', ServiceRequest::STATUS_DIMINTA),
            ])
            ->orderBy('scheduled_at')
            ->limit(5)
            ->get();

        return view('petugas.dashboard', [
            'hospital' => $hospital,
            'hasHospital' => true,
            'visitCount' => $hospital->visits_count ?? 0,
            'todayScheduledCount' => $todayScheduledCount,
            'pendingServiceRequestCount' => $pendingServiceRequestCount,
            'unreadCount' => $unreadCount,
            'upcomingVisits' => $upcomingVisits,
        ]);
    }
}
