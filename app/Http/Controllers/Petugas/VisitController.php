<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\PhraseTemplate;
use App\Models\ServiceRequest;
use App\Models\Visit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class VisitController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('petugas.visit.viewAny');

        $user = $request->user();
        $allowedStatuses = [
            Visit::STATUS_TERJADWAL,
            Visit::STATUS_SELESAI,
            Visit::STATUS_DIBATALKAN,
        ];
        $statusFilter = in_array($request->query('status'), $allowedStatuses, true)
            ? $request->query('status')
            : null;

        if ($user->hospital_id === null) {
            return view('petugas.visits.index', [
                'hasHospital' => false,
                'visits' => collect(),
                'statusFilter' => $statusFilter,
            ]);
        }

        $visits = Visit::query()
            ->where('hospital_id', $user->hospital_id)
            ->when($statusFilter, fn ($query, $status) => $query->where('status', $status))
            ->with('patient')
            ->withCount([
                'serviceRequests as pending_service_requests_count' => fn ($query) => $query->where('status', ServiceRequest::STATUS_DIMINTA),
            ])
            ->orderBy('scheduled_at')
            ->get();

        return view('petugas.visits.index', [
            'hasHospital' => true,
            'visits' => $visits,
            'statusFilter' => $statusFilter,
        ]);
    }

    public function show(Visit $visit): View
    {
        Gate::authorize('petugas.visit.view', $visit);

        $visit->load([
            'patient.communicationProfile',
            'hospital',
            'serviceRequests' => fn ($query) => $query->with('handler')->latest(),
            'messages' => fn ($query) => $query->with(['user', 'phraseTemplate'])->oldest('created_at')->orderBy('id'),
        ]);

        $phraseTemplates = PhraseTemplate::query()
            ->where('is_active', true)
            ->orderBy('category')
            ->orderBy('id')
            ->get();

        return view('petugas.visits.show', compact('visit', 'phraseTemplates'));
    }

    public function complete(Visit $visit): RedirectResponse
    {
        Gate::authorize('petugas.visit.complete', $visit);

        $visit->status = Visit::STATUS_SELESAI;
        $visit->save();

        return redirect()
            ->route('petugas.kunjungan.show', $visit)
            ->with('status', 'Kunjungan ditandai selesai.');
    }
}
