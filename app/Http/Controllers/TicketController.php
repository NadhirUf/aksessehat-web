<?php

namespace App\Http\Controllers;

use App\Models\Visit;
use App\Support\QrCodeSvg;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function show(Request $request, string $qrToken): View
    {
        $visit = $this->findVisitByToken($qrToken);
        $access = $this->resolveAccess($request, $visit);

        $qrSvg = QrCodeSvg::render(
            $visit->ticketUrl(),
            220,
            'QR Tiket Kunjungan ' . $visit->booking_code
        );

        return view('tickets.show', [
            'visit' => $visit,
            'qrSvg' => $qrSvg,
            ...$access,
        ]);
    }

    public function guide(Request $request, string $qrToken): View
    {
        $visit = $this->findVisitByToken($qrToken);
        $access = $this->resolveAccess($request, $visit);

        return view('tickets.guide', [
            'visit' => $visit,
            ...$access,
        ]);
    }

    private function findVisitByToken(string $qrToken): Visit
    {
        return Visit::query()
            ->where('qr_token', $qrToken)
            ->with([
                'patient.caregivers',
                'patient.communicationProfile',
                'hospital.facilities',
                'serviceRequests.handler',
            ])
            ->firstOrFail();
    }

    /**
     * @return array{isPetugasSameHospital: bool, isOwnerOrCaregiver: bool, canSeeFullIdentity: bool, detailUrl: ?string}
     */
    private function resolveAccess(Request $request, Visit $visit): array
    {
        $viewer = $request->user();

        $isPetugasSameHospital = $viewer !== null
            && $viewer->role === 'petugas'
            && $viewer->hospital_id !== null
            && (int) $viewer->hospital_id === (int) $visit->hospital_id;

        $isPasienOwner = $viewer !== null
            && $viewer->role === 'pasien'
            && (int) $visit->patient?->user_id === (int) $viewer->id;

        $isPendampingOwner = $viewer !== null
            && $viewer->role === 'pendamping'
            && $viewer->patients()->where('patients.id', $visit->patient_id)->exists();

        $isAdmin = $viewer !== null && $viewer->role === 'admin';

        $detailUrl = match (true) {
            $isPetugasSameHospital => route('petugas.kunjungan.show', $visit),
            $isPasienOwner => route('pasien.kunjungan.show', $visit),
            $isPendampingOwner => route('pendamping.kunjungan.show', $visit),
            default => null,
        };

        return [
            'isPetugasSameHospital' => $isPetugasSameHospital,
            'isOwnerOrCaregiver' => $isPasienOwner || $isPendampingOwner || $isAdmin,
            'canSeeFullIdentity' => $isPetugasSameHospital || $isPasienOwner || $isPendampingOwner || $isAdmin,
            'detailUrl' => $detailUrl,
        ];
    }
}
