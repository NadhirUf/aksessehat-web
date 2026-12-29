<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\PhraseTemplate;
use App\Models\Visit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class VisitController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('pasien.visit.viewAny');

        $patient = $request->user()->patientProfile;

        if (! $patient) {
            return view('pasien.visits.index', [
                'hasPatientProfile' => false,
                'visits' => collect(),
            ]);
        }

        $visits = $patient->visits()
            ->withUnreadFor($request->user())
            ->with(['hospital', 'serviceRequests'])
            ->orderBy('scheduled_at')
            ->get();

        return view('pasien.visits.index', [
            'hasPatientProfile' => true,
            'visits' => $visits,
        ]);
    }

    public function show(Request $request, Visit $visit): View
    {
        Gate::authorize('pasien.visit.view', $visit);

        $visit->load([
            'patient.communicationProfile',
            'patient.caregivers',
            'hospital.facilities',
            'serviceRequests' => fn ($query) => $query->with('handler')->latest(),
            'messages' => fn ($query) => $query->with(['user', 'phraseTemplate'])->oldest('created_at')->orderBy('id'),
        ]);

        $newMessageCount = $visit->unreadCountFor($request->user());
        $visit->markReadBy($request->user());

        $phraseTemplates = PhraseTemplate::query()
            ->where('is_active', true)
            ->orderBy('category')
            ->orderBy('id')
            ->get();

        return view('pasien.visits.show', compact('visit', 'phraseTemplates', 'newMessageCount'));
    }
}
