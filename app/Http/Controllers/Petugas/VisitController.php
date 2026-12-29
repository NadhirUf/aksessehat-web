<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Http\Requests\Petugas\UpdateVisitQueueRequest;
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

        $search = trim((string) $request->query('q', ''));

        if ($user->hospital_id === null) {
            return view('petugas.visits.index', [
                'hasHospital' => false,
                'visits' => collect(),
                'statusFilter' => $statusFilter,
                'search' => $search,
            ]);
        }

        $visits = Visit::query()
            ->where('hospital_id', $user->hospital_id)
            ->when($statusFilter, fn ($query, $status) => $query->where('status', $status))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery->where('booking_code', 'like', "%{$search}%")
                        ->orWhereHas('patient', fn ($patientQuery) => $patientQuery->where('name', 'like', "%{$search}%"));
                });
            })
            ->withUnreadFor($user)
            ->with(['patient', 'hospital', 'serviceRequests'])
            ->withCount([
                'serviceRequests as pending_service_requests_count' => fn ($query) => $query->where('status', ServiceRequest::STATUS_DIMINTA),
            ])
            ->orderBy('scheduled_at')
            ->get();

        return view('petugas.visits.index', [
            'hasHospital' => true,
            'visits' => $visits,
            'statusFilter' => $statusFilter,
            'search' => $search,
        ]);
    }

    public function lookup(Request $request): RedirectResponse
    {
        Gate::authorize('petugas.visit.viewAny');

        $code = strtoupper(trim((string) $request->query('kode', '')));

        if ($code === '' || $request->user()->hospital_id === null) {
            return redirect()
                ->route('petugas.kunjungan.index')
                ->with('error', 'Masukkan kode booking untuk mencari kunjungan pasien.');
        }

        $visit = Visit::query()
            ->where('hospital_id', $request->user()->hospital_id)
            ->where('booking_code', $code)
            ->first();

        if (! $visit) {
            return redirect()
                ->route('petugas.kunjungan.index', ['q' => $code])
                ->with('error', "Kode booking {$code} tidak ditemukan di rumah sakit Anda.");
        }

        return redirect()->route('petugas.kunjungan.show', $visit);
    }

    public function show(Request $request, Visit $visit): View
    {
        Gate::authorize('petugas.visit.view', $visit);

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

        return view('petugas.visits.show', compact('visit', 'phraseTemplates', 'newMessageCount'));
    }

    public function updateQueue(UpdateVisitQueueRequest $request, Visit $visit): RedirectResponse
    {
        Gate::authorize('petugas.visit.manageQueue', $visit);

        $validated = $request->validated();

        if (array_key_exists('room_name', $validated) && $validated['room_name'] !== null) {
            $visit->room_name = $validated['room_name'];
        }
        if (array_key_exists('doctor_name', $validated) && $validated['doctor_name'] !== null) {
            $visit->doctor_name = $validated['doctor_name'];
        }
        if (array_key_exists('companion_staff_name', $validated)) {
            $visit->companion_staff_name = $validated['companion_staff_name'];
        }

        if (! empty($validated['queue_status'])) {
            $nextQueueStatus = $validated['queue_status'];
            $visit->queue_status = $nextQueueStatus;

            if ($nextQueueStatus === Visit::QUEUE_CHECKIN && $visit->checked_in_at === null) {
                $visit->checked_in_at = now();
            }
            if ($nextQueueStatus === Visit::QUEUE_DIPANGGIL) {
                $visit->called_at = now();
                if ($visit->checked_in_at === null) {
                    $visit->checked_in_at = now();
                }
            }
        }

        $visit->save();

        $statusMessage = match ($validated['queue_status'] ?? null) {
            Visit::QUEUE_CHECKIN => 'Pasien tercatat sudah check-in di loket.',
            Visit::QUEUE_DIPANGGIL => 'Pasien dipanggil ke ruangan secara visual.',
            Visit::QUEUE_DIPERIKSA => 'Status pasien diperbarui menjadi sedang diperiksa dokter.',
            default => 'Informasi ruangan, dokter, dan pendamping RS diperbarui.',
        };

        $redirectTo = $request->input('redirect_to') === 'ticket'
            ? $visit->ticketUrl()
            : route('petugas.kunjungan.show', $visit);

        return redirect($redirectTo)->with('status', $statusMessage);
    }

    public function complete(Visit $visit): RedirectResponse
    {
        Gate::authorize('petugas.visit.complete', $visit);

        $visit->status = Visit::STATUS_SELESAI;
        $visit->queue_status = Visit::QUEUE_SELESAI;
        $visit->save();

        return redirect()
            ->route('petugas.kunjungan.show', $visit)
            ->with('status', 'Kunjungan ditandai selesai.');
    }
}
