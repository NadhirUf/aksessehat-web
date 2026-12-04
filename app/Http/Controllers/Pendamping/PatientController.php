<?php

namespace App\Http\Controllers\Pendamping;

use App\Http\Controllers\Controller;
use App\Http\Requests\PatientRequest;
use App\Models\Patient;
use App\Support\CommunicationOptions;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PatientController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Patient::class);

        $userId = $request->user()->id;

        $patients = Patient::query()
            ->with('communicationProfile')
            ->whereHas('caregivers', fn ($query) => $query->where('users.id', $userId))
            ->orderBy('name')
            ->paginate(10);

        return view('pendamping.patients.index', compact('patients'));
    }

    public function create(): View
    {
        Gate::authorize('create', Patient::class);

        return view('pendamping.patients.create');
    }

    public function store(PatientRequest $request): RedirectResponse
    {
        Gate::authorize('create', Patient::class);

        $user = $request->user();

        $patient = DB::transaction(function () use ($request, $user) {
            $patient = new Patient($request->patientData());
            $patient->created_by = $user->id;
            $patient->save();

            $patient->caregivers()->attach($user->id);
            $patient->communicationProfile()->create($request->profileData());

            return $patient;
        });

        return redirect()
            ->route('pendamping.patients.show', $patient)
            ->with('status', 'Data pasien sudah disimpan.');
    }

    public function show(Patient $patient): View
    {
        Gate::authorize('view', $patient);

        $patient->load('communicationProfile');
        $visits = $patient->visits()->with('hospital')->latest('scheduled_at')->get();

        return view('pendamping.patients.show', compact('patient', 'visits'));
    }

    public function edit(Patient $patient): View
    {
        Gate::authorize('update', $patient);

        $patient->load('communicationProfile');

        return view('pendamping.patients.edit', compact('patient'));
    }

    public function update(PatientRequest $request, Patient $patient): RedirectResponse
    {
        Gate::authorize('update', $patient);

        DB::transaction(function () use ($request, $patient) {
            $patient->update($request->patientData());
            $patient->communicationProfile()->updateOrCreate([], $request->profileData());
        });

        return redirect()
            ->route('pendamping.patients.show', $patient)
            ->with('status', 'Data pasien sudah diubah.');
    }

    public function destroy(Patient $patient): RedirectResponse
    {
        Gate::authorize('delete', $patient);

        try {
            $patient->delete();
        } catch (QueryException $e) {
            // Misalnya pasien masih punya data kunjungan.
            return redirect()
                ->route('pendamping.patients.show', $patient)
                ->with('error', 'Pasien ini belum bisa dihapus karena masih punya data kunjungan.');
        }

        return redirect()
            ->route('pendamping.patients.index')
            ->with('status', 'Data pasien sudah dihapus.');
    }
}
