<?php

namespace App\Http\Controllers\Pendamping;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pendamping\PatientRequest;
use App\Http\Requests\Pendamping\StorePatientRequest;
use App\Http\Requests\Pendamping\UpdatePatientRequest;
use App\Models\Patient;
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

        $patients = $request->user()
            ->patients()
            ->with('communicationProfile')
            ->latest('patients.created_at')
            ->get();

        return view('pendamping.patients.index', compact('patients'));
    }

    public function create(): View
    {
        Gate::authorize('create', Patient::class);

        return view('pendamping.patients.create');
    }

    public function store(StorePatientRequest $request): RedirectResponse
    {
        Gate::authorize('create', Patient::class);

        $patient = DB::transaction(function () use ($request): Patient {
            $patient = new Patient([
                'name' => $request->validated('name'),
                'birth_date' => $request->validated('birth_date'),
            ]);
            $patient->created_by = $request->user()->id;
            $patient->save();

            $patient->caregivers()->syncWithoutDetaching([$request->user()->id]);

            $patient->communicationProfile()->create($this->profilePayload($request));

            return $patient;
        });

        return redirect()
            ->route('pendamping.pasien.show', $patient)
            ->with('status', 'Data pasien berhasil ditambahkan.');
    }

    public function show(Patient $patient): View
    {
        Gate::authorize('view', $patient);

        $patient->load(['communicationProfile', 'account']);

        return view('pendamping.patients.show', compact('patient'));
    }

    public function edit(Patient $patient): View
    {
        Gate::authorize('update', $patient);

        $patient->load('communicationProfile');

        return view('pendamping.patients.edit', compact('patient'));
    }

    public function update(UpdatePatientRequest $request, Patient $patient): RedirectResponse
    {
        Gate::authorize('update', $patient);

        DB::transaction(function () use ($request, $patient): void {
            $patient->update([
                'name' => $request->validated('name'),
                'birth_date' => $request->validated('birth_date'),
            ]);

            $patient->communicationProfile()->updateOrCreate(
                [],
                $this->profilePayload($request)
            );
        });

        return redirect()
            ->route('pendamping.pasien.show', $patient)
            ->with('status', 'Data pasien berhasil diperbarui.');
    }

    public function destroy(Patient $patient): RedirectResponse
    {
        Gate::authorize('delete', $patient);

        $patient->delete();

        return redirect()
            ->route('pendamping.pasien.index')
            ->with('status', 'Data pasien berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function profilePayload(PatientRequest $request): array
    {
        return [
            'disability_types' => array_values($request->validated('disability_types', [])),
            'preferred_methods' => array_values($request->validated('preferred_methods', [])),
            'needs_interpreter' => $request->boolean('needs_interpreter'),
            'needs_companion' => $request->boolean('needs_companion'),
            'notes' => $request->validated('notes'),
        ];
    }
}
