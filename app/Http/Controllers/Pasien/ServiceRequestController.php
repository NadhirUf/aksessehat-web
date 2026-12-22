<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pasien\StoreServiceRequestRequest;
use App\Http\Requests\Pasien\UpdateServiceRequestRequest;
use App\Models\ServiceRequest;
use App\Models\Visit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ServiceRequestController extends Controller
{
    public function store(StoreServiceRequestRequest $request, Visit $visit): RedirectResponse
    {
        Gate::authorize('pasien.service-request.create', $visit);

        $serviceRequest = new ServiceRequest([
            'type' => $request->validated('type'),
            'notes' => $request->validated('notes'),
        ]);
        $serviceRequest->visit_id = $visit->id;
        $serviceRequest->status = ServiceRequest::STATUS_DIMINTA;
        $serviceRequest->save();

        return redirect()
            ->route('pasien.kunjungan.show', $visit)
            ->with('status', 'Permintaan layanan berhasil dikirim.');
    }

    public function edit(ServiceRequest $serviceRequest): View
    {
        Gate::authorize('pasien.service-request.update', $serviceRequest);

        return view('pasien.service-requests.edit', compact('serviceRequest'));
    }

    public function update(UpdateServiceRequestRequest $request, ServiceRequest $serviceRequest): RedirectResponse
    {
        Gate::authorize('pasien.service-request.update', $serviceRequest);

        $serviceRequest->fill([
            'type' => $request->validated('type'),
            'notes' => $request->validated('notes'),
        ]);
        $serviceRequest->save();

        return redirect()
            ->route('pasien.kunjungan.show', $serviceRequest->visit_id)
            ->with('status', 'Permintaan layanan berhasil diperbarui.');
    }

    public function cancel(ServiceRequest $serviceRequest): RedirectResponse
    {
        Gate::authorize('pasien.service-request.cancel', $serviceRequest);

        $serviceRequest->status = ServiceRequest::STATUS_DIBATALKAN;
        $serviceRequest->save();

        return redirect()
            ->route('pasien.kunjungan.show', $serviceRequest->visit_id)
            ->with('status', 'Permintaan layanan berhasil dibatalkan.');
    }
}
