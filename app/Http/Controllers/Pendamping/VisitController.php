<?php

namespace App\Http\Controllers\Pendamping;

use App\Http\Controllers\Controller;
use App\Http\Requests\VisitRequest;
use App\Models\Hospital;
use App\Models\Patient;
use App\Models\Visit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class VisitController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Visit::class);

        $userId = $request->user()->id;

        $visits = Visit::query()
            ->with(['patient', 'hospital', 'serviceRequests'])
            ->whereHas('patient.caregivers', fn ($query) => $query->where('users.id', $userId))
            ->orderBy('scheduled_at')
            ->paginate(10);

        return view('pendamping.visits.index', compact('visits'));
    }

    public function create(Request $request): View
    {
        Gate::authorize('create', Visit::class);

        $userId = $request->user()->id;

        $patients = Patient::query()
            ->whereHas('caregivers', fn ($query) => $query->where('users.id', $userId))
            ->orderBy('name')
            ->get();

        $requestedPatientId = $request->integer('patient_id');
        $selectedPatientId = $patients->contains('id', $requestedPatientId) ? $requestedPatientId : null;

        $hospitals = Hospital::query()
            ->with(['facilities' => fn ($query) => $query->where('is_available', true)->orderBy('name')])
            ->orderBy('name')
            ->get();

        return view('pendamping.visits.create', compact('patients', 'selectedPatientId', 'hospitals'));
    }

    public function store(VisitRequest $request): RedirectResponse
    {
        $patient = Patient::findOrFail($request->validated('patient_id'));
        Gate::authorize('create', [Visit::class, $patient]);

        $user = $request->user();

        $visit = DB::transaction(function () use ($request, $patient, $user) {
            $visit = new Visit($request->visitData());
            $visit->patient_id = $patient->id;
            $visit->status = 'terjadwal';
            $visit->created_by = $user->id;
            $visit->save();

            $notes = $request->serviceRequestNotes();

            foreach ($request->serviceRequestTypes() as $type) {
                $visit->serviceRequests()->create([
                    'type' => $type,
                    'status' => 'diminta',
                    'notes' => $notes,
                ]);
            }

            return $visit;
        });

        return redirect()
            ->route('pendamping.visits.show', $visit)
            ->with('status', 'Kunjungan sudah disimpan');
    }

    public function show(Visit $visit): View
    {
        Gate::authorize('view', $visit);

        $visit->load([
            'patient',
            'hospital.facilities' => fn ($query) => $query->where('is_available', true)->orderBy('name'),
            'serviceRequests' => fn ($query) => $query->orderBy('id'),
        ]);

        return view('pendamping.visits.show', compact('visit'));
    }
}
