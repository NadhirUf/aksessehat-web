@props([
    'type' => 'status',
    'message' => null,
])

@php
    $styles = match ($type) {
        'error' => 'bg-rose-50 border-rose-800 text-rose-950',
        'warning' => 'bg-amber-50 border-amber-700 text-amber-950',
        default => 'bg-emerald-50 border-emerald-700 text-emerald-950',
    };
    $roleAttr = $type === 'error' ? 'alert' : 'status';
@endphp

<div role="{{ $roleAttr }}" {{ $attributes->merge(['class' => "flex items-start gap-3 border-2 rounded-xl p-4 text-lg font-medium leading-relaxed {$styles}"]) }}>
    @if ($type === 'error')
        <svg class="w-5 h-5 mt-1 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <circle cx="12" cy="12" r="9" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v5m0 3h.01" />
        </svg>
    @elseif ($type === 'warning')
        <svg class="w-5 h-5 mt-1 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86l-7.5 13A2 2 0 004.5 20h15a2 2 0 001.71-3.14l-7.5-13a2 2 0 00-3.42 0z" />
        </svg>
    @else
        <svg class="w-5 h-5 mt-1 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <circle cx="12" cy="12" r="9" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4" />
        </svg>
    @endif
    <div class="flex-1">
        {{ $message ?? $slot }}
    </div>
</div>
