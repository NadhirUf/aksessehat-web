@props(['messages'])

@if ($messages)
    <ul {{ $attributes->merge(['class' => 'text-base font-medium text-rose-800 space-y-1', 'role' => 'alert']) }}>
        @foreach ((array) $messages as $message)
            <li class="flex items-start gap-2 px-3 py-2 rounded-lg bg-red-50 border border-red-300 text-base sm:text-lg font-medium text-red-900">
                <svg class="w-5 h-5 shrink-0 mt-1 text-red-800" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="10" />
                    <path d="M12 8v4" />
                    <path d="M12 16h.01" />
                </svg>
                <span>{{ $message }}</span>
            </li>
        @endforeach
    </ul>
@endif
