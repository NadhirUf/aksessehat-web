@props(['status'])

@if ($status)
    <div role="status" {{ $attributes->merge(['class' => 'flex items-start gap-2.5 p-3.5 rounded-xl bg-emerald-50 border border-emerald-300 text-base sm:text-lg font-medium text-emerald-950']) }}>
        <svg class="w-5 h-5 shrink-0 mt-0.5 text-emerald-800" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M20 6 9 17l-5-5" />
        </svg>
        <span>{{ $status }}</span>
    </div>
@endif
