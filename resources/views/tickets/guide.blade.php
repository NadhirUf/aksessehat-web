@php
    $caregiverNames = $visit->patient?->caregivers?->pluck('name')->filter()->values() ?? collect();
    $displayPatientName = $canSeeFullIdentity ? ($visit->patient?->name ?? 'Pasien') : $visit->maskedPatientName();
    $profile = $canSeeFullIdentity ? $visit->patient?->communicationProfile : null;
    $methods = collect($profile?->preferred_methods ?? [])
        ->map(fn ($item) => \App\Models\CommunicationProfile::PREFERRED_METHODS[$item] ?? $item);
    $facilities = $visit->hospital?->facilities ?? collect();
@endphp

@include('tickets.layout', ['title' => 'Panduan Menuju Dokter & Ruangan', 'slot' => new \Illuminate\Support\HtmlString(view('tickets._guide-body', compact(
    'visit',
    'caregiverNames',
    'displayPatientName',
    'profile',
    'methods',
    'facilities',
    'canSeeFullIdentity',
    'detailUrl'
))->render())])
