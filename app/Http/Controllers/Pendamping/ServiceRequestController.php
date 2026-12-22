<?php

namespace App\Http\Controllers\Pendamping;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pendamping\StoreServiceRequestRequest;
use App\Models\ServiceRequest;
use App\Models\Visit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class ServiceRequestController extends Controller
{
    public function store(StoreServiceRequestRequest $request, Visit $visit): RedirectResponse
    {
        Gate::authorize('create', [ServiceRequest::class, $visit]);

        $serviceRequest = new ServiceRequest([
            'type' => $request->validated('type'),
            'notes' => $request->validated('notes'),
        ]);
        $serviceRequest->visit_id = $visit->id;
        $serviceRequest->status = ServiceRequest::STATUS_DIMINTA;
        $serviceRequest->save();

        return redirect()
            ->route('pendamping.kunjungan.show', $visit)
            ->with('status', 'Permintaan layanan berhasil dikirim.');
    }

    public function cancel(ServiceRequest $serviceRequest): RedirectResponse
    {
        Gate::authorize('cancel', $serviceRequest);

        $serviceRequest->status = ServiceRequest::STATUS_DIBATALKAN;
        $serviceRequest->save();

        return redirect()
            ->route('pendamping.kunjungan.show', $serviceRequest->visit_id)
            ->with('status', 'Permintaan layanan berhasil dibatalkan.');
    }

    public function edit(ServiceRequest $serviceRequest): \Illuminate\View\View
    {
        Gate::authorize('update', $serviceRequest);

        return view('pendamping.service-requests.edit', compact('serviceRequest'));
    }

    public function update(\App\Http\Requests\Pendamping\UpdateServiceRequestRequest $request, ServiceRequest $serviceRequest): RedirectResponse
    {
        Gate::authorize('update', $serviceRequest);

        $serviceRequest->fill([
            'type' => $request->validated('type'),
            'notes' => $request->validated('notes'),
        ]);
        $serviceRequest->save();

        return redirect()
            ->route('pendamping.kunjungan.show', $serviceRequest->visit_id)
            ->with('status', 'Permintaan layanan berhasil diperbarui.');
    }
}
