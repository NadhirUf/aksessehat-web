@props([
    'status' => '',
    'label' => '',
    'prefix' => true,
])

@php
    $tone = match ($status) {
        'terjadwal', 'diminta' => 'bg-amber-50 border-amber-700 text-amber-950',
        'diproses' => 'bg-teal-50 border-teal-700 text-teal-950',
        'selesai' => 'bg-emerald-50 border-emerald-700 text-emerald-950',
        'dibatalkan' => 'bg-rose-50 border-rose-800 text-rose-950',
        default => 'bg-slate-100 border-slate-600 text-slate-900',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-2 self-start px-3.5 py-1.5 rounded-lg border-2 text-base font-semibold leading-snug {$tone}"]) }}>
    @if ($status === 'selesai')
        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
        </svg>
    @elseif ($status === 'dibatalkan')
        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
        </svg>
    @else
        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <circle cx="12" cy="12" r="9" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2" />
        </svg>
    @endif
    <span>{{ $prefix ? 'Status: ' . $label : $label }}</span>
</span>
