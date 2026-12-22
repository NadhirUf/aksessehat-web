<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Http\Requests\Petugas\UpdateServiceRequestActionRequest;
use App\Models\ServiceRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class ServiceRequestController extends Controller
{
    public function updateAction(UpdateServiceRequestActionRequest $request, ServiceRequest $serviceRequest): RedirectResponse
    {
        $action = $request->validated('action');

        Gate::authorize('petugas.service-request.transition', [$serviceRequest, $action]);

        $serviceRequest->status = match ($action) {
            'proses' => ServiceRequest::STATUS_DIPROSES,
            'selesaikan' => ServiceRequest::STATUS_SELESAI,
        };
        $serviceRequest->handled_by = $request->user()->id;
        $serviceRequest->save();

        $message = $action === 'proses'
            ? 'Permintaan layanan sedang diproses.'
            : 'Permintaan layanan selesai ditangani.';

        return redirect()
            ->route('petugas.kunjungan.show', $serviceRequest->visit_id)
            ->with('status', $message);
    }
}
