<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\ServiceRequest;
use App\Models\Visit;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user()->load('hospital');

        if ($user->hospital_id === null) {
            return view('petugas.dashboard', [
                'hasHospital' => false,
                'todayScheduledCount' => 0,
                'pendingServiceRequestCount' => 0,
            ]);
        }

        $todayScheduledCount = Visit::query()
            ->where('hospital_id', $user->hospital_id)
            ->where('status', Visit::STATUS_TERJADWAL)
            ->whereDate('scheduled_at', today())
            ->count();

        $pendingServiceRequestCount = ServiceRequest::query()
            ->where('status', ServiceRequest::STATUS_DIMINTA)
            ->whereHas('visit', fn ($query) => $query->where('hospital_id', $user->hospital_id))
            ->count();

        return view('petugas.dashboard', [
            'hasHospital' => true,
            'todayScheduledCount' => $todayScheduledCount,
            'pendingServiceRequestCount' => $pendingServiceRequestCount,
        ]);
    }
}
