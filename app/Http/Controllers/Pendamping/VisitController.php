<?php

namespace App\Http\Controllers\Pendamping;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pendamping\StoreVisitRequest;
use App\Http\Requests\Pendamping\UpdateVisitRequest;
use App\Http\Requests\Pendamping\VisitRequest;
use App\Models\Hospital;
use App\Models\PhraseTemplate;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class VisitController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Visit::class);

        $visits = Visit::query()
            ->whereHas('patient.caregivers', fn ($query) => $query->where('users.id', $request->user()->id))
            ->withUnreadFor($request->user())
            ->with(['patient', 'hospital', 'serviceRequests'])
            ->orderBy('scheduled_at')
            ->get();

        return view('pendamping.visits.index', compact('visits'));
    }

    public function create(Request $request): View
    {
        Gate::authorize('create', Visit::class);

        return view('pendamping.visits.create', $this->formOptions($request->user()));
    }

    public function store(StoreVisitRequest $request): RedirectResponse
    {
        Gate::authorize('create', Visit::class);

        $visit = new Visit($this->visitAttributes($request));
        $visit->patient_id = $request->user()
            ->patients()
            ->findOrFail($request->validated('patient_id'))
            ->id;
        $visit->status = Visit::STATUS_TERJADWAL;
        $visit->save();

        return redirect()
            ->route('pendamping.kunjungan.show', $visit)
            ->with('status', 'Kunjungan berhasil dibuat.');
    }

    public function show(Request $request, Visit $visit): View
    {
        Gate::authorize('view', $visit);

        $visit->load([
            'patient.caregivers',
            'patient.communicationProfile',
            'hospital.facilities',
            'serviceRequests' => fn ($query) => $query->with('handler')->latest(),
            'messages' => fn ($query) => $query->with('user')->oldest('created_at')->orderBy('id'),
        ]);

        $newMessageCount = $visit->unreadCountFor($request->user());
        $visit->markReadBy($request->user());

        $phraseTemplates = PhraseTemplate::query()
            ->where('is_active', true)
            ->orderBy('category')
            ->orderBy('id')
            ->get();

        return view('pendamping.visits.show', compact('visit', 'phraseTemplates', 'newMessageCount'));
    }

    public function edit(Request $request, Visit $visit): View
    {
        Gate::authorize('update', $visit);

        return view('pendamping.visits.edit', array_merge(
            ['visit' => $visit],
            $this->formOptions($request->user())
        ));
    }

    public function update(UpdateVisitRequest $request, Visit $visit): RedirectResponse
    {
        Gate::authorize('update', $visit);

        $visit->fill($this->visitAttributes($request));
        $visit->patient_id = $request->user()
            ->patients()
            ->findOrFail($request->validated('patient_id'))
            ->id;
        $visit->save();

        return redirect()
            ->route('pendamping.kunjungan.show', $visit)
            ->with('status', 'Jadwal kunjungan berhasil diperbarui.');
    }

    public function cancel(Visit $visit): RedirectResponse
    {
        Gate::authorize('cancel', $visit);

        $visit->status = Visit::STATUS_DIBATALKAN;
        $visit->save();

        return redirect()
            ->route('pendamping.kunjungan.show', $visit)
            ->with('status', 'Kunjungan berhasil dibatalkan.');
    }

    /**
     * @return array<string, mixed>
     */
    private function formOptions(User $user): array
    {
        return [
            'patients' => $user->patients()->orderBy('name')->get(),
            'hospitals' => Hospital::query()->with('facilities')->orderBy('name')->get(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function visitAttributes(VisitRequest $request): array
    {
        return [
            'hospital_id' => $request->validated('hospital_id'),
            'department' => $request->validated('department'),
            'doctor_name' => $request->validated('doctor_name'),
            'room_name' => $request->validated('room_name'),
            'guarantor' => $request->validated('guarantor') ?: 'Umum / Mandiri',
            'scheduled_at' => $request->validated('scheduled_at'),
            'notes' => $request->validated('notes'),
        ];
    }

    public function destroy(Visit $visit): RedirectResponse
    {
        Gate::authorize('delete', $visit);

        if ($visit->messages()->exists()) {
            return redirect()
                ->route('pendamping.kunjungan.show', $visit)
                ->with('error', 'Kunjungan ini punya riwayat percakapan, sehingga tidak dapat dihapus.');
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($visit): void {
            $visit->serviceRequests()->delete();
            $visit->reads()->delete();
            $visit->delete();
        });

        return redirect()
            ->route('pendamping.kunjungan.index')
            ->with('status', 'Kunjungan berhasil dihapus.');
    }
}
