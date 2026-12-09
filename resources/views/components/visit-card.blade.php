@props([
    'visit',
    'showUrl',
    'editUrl' => null,
    'showPatient' => true,
    'showHospital' => true,
    'showLabel' => 'Lihat Detail',
    'requestSummary' => null,
])

<article class="bg-white border border-slate-300 rounded-xl p-5 sm:p-6 shadow-sm space-y-4">
    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
        <div class="space-y-1.5">
            @if ($showPatient)
                <h2 class="text-xl font-semibold text-slate-900">
                    {{ $visit->patient->name }}
                </h2>
                <p class="text-lg font-medium text-slate-800">
                    @if ($showHospital)
                        {{ $visit->hospital->name }} — {{ $visit->department ?: '-' }}
                    @else
                        Poli / Layanan: {{ $visit->department ?: '-' }}
                    @endif
                </p>
            @else
                <h2 class="text-xl font-semibold text-slate-900">
                    {{ $visit->hospital->name }}
                </h2>
                <p class="text-lg font-medium text-slate-800">
                    Poli: {{ $visit->department ?: '-' }}
                </p>
            @endif

            <p class="text-lg text-slate-700 tabular-nums">
                Jadwal: {{ $visit->scheduled_at->format('d-m-Y H:i') }}
            </p>
        </div>

        <x-status-badge :status="$visit->status" :label="$visit->statusLabel()" />
    </div>

    @php
        $unreadMessages = array_key_exists('unread_count', $visit->getAttributes())
            ? (int) $visit->getAttribute('unread_count')
            : 0;
    @endphp
    @if ($unreadMessages > 0)
        <p class="inline-flex items-center gap-2 px-4 py-2 rounded-lg border-2 border-amber-800 bg-amber-100 text-lg font-semibold text-amber-950">
            <svg class="w-6 h-6 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <rect x="3" y="5" width="18" height="14" rx="2" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 7l9 6 9-6" />
            </svg>
            <span>{{ $unreadMessages }} pesan baru</span>
        </p>
    @endif

    <p class="text-lg text-slate-800 font-medium tabular-nums">
        {{ $requestSummary ?? 'Permintaan layanan: ' . $visit->serviceRequests->count() }}
    </p>

    <div class="flex flex-col sm:flex-row gap-3 pt-1">
        <a
            href="{{ $showUrl }}"
            class="inline-flex items-center justify-center min-h-[48px] px-5 py-3 bg-teal-700 text-white text-lg font-semibold rounded-lg hover:bg-teal-800 focus:outline-none focus-visible:ring-4 focus-visible:ring-teal-600 focus-visible:ring-offset-2 transition-colors duration-150"
        >
            {{ $showLabel }}
        </a>

        @if ($editUrl)
            <a
                href="{{ $editUrl }}"
                class="inline-flex items-center justify-center min-h-[48px] px-5 py-3 bg-white border-2 border-slate-700 text-slate-900 text-lg font-semibold rounded-lg hover:bg-slate-100 focus:outline-none focus-visible:ring-4 focus-visible:ring-teal-600 focus-visible:ring-offset-2 transition-colors duration-150"
            >
                Ubah Jadwal
            </a>
        @endif
    </div>
</article>
