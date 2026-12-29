<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\Visit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        Gate::authorize('pasien.visit.viewAny');

        $patient = $request->user()->patientProfile?->load(['communicationProfile', 'caregivers']);

        $scheduledCount = $patient
            ? $patient->visits()->where('status', Visit::STATUS_TERJADWAL)->count()
            : 0;

        $unreadCount = $patient
            ? Message::query()
                ->whereIn('messages.visit_id', Visit::query()->where('patient_id', $patient->id)->select('visits.id'))
                ->unreadFor($request->user())
                ->count()
            : 0;

        $upcomingVisits = $patient
            ? $patient->visits()
                ->where('status', Visit::STATUS_TERJADWAL)
                ->withUnreadFor($request->user())
                ->with(['hospital.facilities', 'patient.caregivers', 'serviceRequests'])
                ->orderBy('scheduled_at')
                ->limit(3)
                ->get()
            : collect();

        $primaryVisit = $upcomingVisits->first();

        return view('pasien.dashboard', [
            'hasPatientProfile' => $patient !== null,
            'patient' => $patient,
            'scheduledCount' => $scheduledCount,
            'unreadCount' => $unreadCount,
            'upcomingVisits' => $upcomingVisits,
            'primaryVisit' => $primaryVisit,
        ]);
    }
}
