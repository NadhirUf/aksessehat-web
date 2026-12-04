@php
    $statusBadge = function (string $status): array {
        return match ($status) {
            'selesai' => [
                'label' => \App\Support\ServiceRequestOptions::visitStatusLabel($status),
                'class' => 'bg-emerald-50 border-emerald-300 text-emerald-950',
                'icon' => 'check',
            ],
            'berlangsung' => [
                'label' => \App\Support\ServiceRequestOptions::visitStatusLabel($status),
                'class' => 'bg-[#24553F]/10 border-[#24553F]/40 text-[#1B4130]',
                'icon' => 'activity',
            ],
            'dibatalkan' => [
                'label' => \App\Support\ServiceRequestOptions::visitStatusLabel($status),
                'class' => 'bg-red-50 border-red-300 text-red-950',
                'icon' => 'x',
            ],
            default => [
                'label' => \App\Support\ServiceRequestOptions::visitStatusLabel($status),
                'class' => 'bg-[#FBF6EE] border-[#D5AD72] text-[#3B2810]',
                'icon' => 'clock',
            ],
        };
    };
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-semibold text-slate-900 leading-tight">Kunjungan</h1>
                <p class="mt-1 text-base text-slate-700">Daftar jadwal kunjungan pasien ke rumah sakit</p>
            </div>

            <a href="{{ route('pendamping.visits.create') }}"
               class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 min-h-12 px-5 py-3 text-lg font-semibold text-white bg-[#24553F] rounded-xl border-2 border-[#24553F] hover:bg-[#1B4130] focus:outline-none focus-visible:ring-[3px] focus-visible:ring-slate-900 focus-visible:ring-offset-2 focus-visible:ring-offset-white transition-colors duration-150 motion-reduce:transition-none">
                <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 5v14" />
                    <path d="M5 12h14" />
                </svg>
                <span>Tambah kunjungan</span>
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div role="status" class="flex items-start gap-3 p-4 text-lg font-medium text-emerald-950 bg-emerald-50 border-2 border-emerald-800 rounded-xl">
                    <svg class="w-5 h-5 shrink-0 mt-1 text-emerald-800" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M20 6 9 17l-5-5" />
                    </svg>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            <div class="space-y-4">
                @forelse ($visits as $visit)
                    @php
                        $badge = $statusBadge($visit->status);
                    @endphp
                    <a href="{{ route('pendamping.visits.show', $visit) }}"
                       class="block p-5 sm:p-6 bg-white border-2 border-slate-800 border-l-4 border-l-[#24553F] rounded-2xl hover:bg-slate-50 focus:outline-none focus-visible:ring-[3px] focus-visible:ring-slate-900 focus-visible:ring-offset-2 focus-visible:ring-offset-[#F7F6F2] transition-colors duration-150 motion-reduce:transition-none">
                        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                            <div class="space-y-1">
                                <h2 class="text-xl sm:text-2xl font-semibold text-slate-900">
                                    {{ $visit->patient->name }}
                                </h2>
                                <p class="text-lg font-medium text-slate-800">
                                    {{ $visit->hospital->name }} ({{ $visit->hospital->city }})
                                </p>
                                <p class="text-base text-slate-700">
                                    Poli: {{ $visit->department ?? 'Kunjungan umum' }}
                                </p>
                                <p class="text-base font-medium text-slate-800 tabular-nums">
                                    Waktu: {{ \Illuminate\Support\Carbon::parse($visit->scheduled_at)->format('d-m-Y H:i') }}
                                </p>
                            </div>

                            <div class="flex sm:flex-col items-start sm:items-end justify-between gap-3 shrink-0">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border text-sm sm:text-base font-medium {{ $badge['class'] }}">
                                    @if ($badge['icon'] === 'check')
                                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M20 6 9 17l-5-5" />
                                        </svg>
                                    @elseif ($badge['icon'] === 'activity')
                                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M22 12h-4l-3 9L9 3l-3 9H2" />
                                        </svg>
                                    @elseif ($badge['icon'] === 'x')
                                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <circle cx="12" cy="12" r="10" />
                                            <path d="m15 9-6 6" />
                                            <path d="m9 9 6 6" />
                                        </svg>
                                    @else
                                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <circle cx="12" cy="12" r="10" />
                                            <polyline points="12 6 12 12 16 14" />
                                        </svg>
                                    @endif
                                    <span>{{ $badge['label'] }}</span>
                                </span>

                                <span class="inline-flex items-center gap-1.5 text-base font-medium text-[#24553F]">
                                    <span>Lihat detail</span>
                                    <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="m9 18 6-6-6-6" />
                                    </svg>
                                </span>
                            </div>
                        </div>

                        @if ($visit->serviceRequests->isNotEmpty())
                            <div class="mt-4 pt-4 border-t border-slate-200 flex flex-wrap gap-2">
                                @foreach ($visit->serviceRequests as $sr)
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#EFECE6] text-slate-900 text-sm sm:text-base font-medium border border-slate-300">
                                        <svg class="w-4 h-4 shrink-0 text-[#24553F]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M12 5v14" />
                                            <path d="M5 12h14" />
                                        </svg>
                                        <span>{{ \App\Support\ServiceRequestOptions::typeLabel($sr->type) }}</span>
                                    </span>
                                @endforeach
                            </div>
                        @endif
                    </a>
                @empty
                    <div class="p-6 bg-white border border-slate-200 rounded-2xl space-y-3">
                        <p class="text-xl font-semibold text-slate-900">Belum ada kunjungan</p>
                        <p class="text-base text-slate-700">Tekan tombol Tambah kunjungan untuk membuat jadwal kunjungan pasien ke rumah sakit</p>
                    </div>
                @endforelse
            </div>

            @if ($visits->hasPages())
                <div class="pt-2">
                    {{ $visits->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
