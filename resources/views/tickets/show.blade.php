@php
    $queueSteps = [
        ['key' => \App\Models\Visit::QUEUE_MENUNGGU_CHECKIN, 'order' => 1, 'label' => 'Terdaftar'],
        ['key' => \App\Models\Visit::QUEUE_CHECKIN, 'order' => 2, 'label' => 'Check-in Loket'],
        ['key' => \App\Models\Visit::QUEUE_DIPANGGIL, 'order' => 3, 'label' => 'Dipanggil ke Ruangan'],
        ['key' => \App\Models\Visit::QUEUE_DIPERIKSA, 'order' => 4, 'label' => 'Diperiksa Dokter'],
        ['key' => \App\Models\Visit::QUEUE_SELESAI, 'order' => 5, 'label' => 'Selesai'],
    ];

    $currentOrder = match ($visit->queue_status) {
        \App\Models\Visit::QUEUE_MENUNGGU_CHECKIN => 1,
        \App\Models\Visit::QUEUE_CHECKIN => 2,
        \App\Models\Visit::QUEUE_DIPANGGIL => 3,
        \App\Models\Visit::QUEUE_DIPERIKSA => 4,
        \App\Models\Visit::QUEUE_SELESAI => 5,
        default => 0,
    };

    $caregiverNames = $visit->patient?->caregivers?->pluck('name')->filter()->values() ?? collect();
    $displayPatientName = $canSeeFullIdentity ? ($visit->patient?->name ?? 'Pasien') : $visit->maskedPatientName();
@endphp

@include('tickets.layout', ['title' => 'Detail Pendaftaran & QR Antrian', 'slot' => new \Illuminate\Support\HtmlString(view('tickets._show-body', compact(
    'visit',
    'qrSvg',
    'queueSteps',
    'currentOrder',
    'caregiverNames',
    'displayPatientName',
    'isPetugasSameHospital',
    'isOwnerOrCaregiver',
    'canSeeFullIdentity',
    'detailUrl'
))->render())])
