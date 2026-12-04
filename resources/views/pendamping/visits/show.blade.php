@php
    $visitStatusMeta = match ($visit->status) {
        'selesai' => [
            'label' => \App\Support\ServiceRequestOptions::visitStatusLabel($visit->status),
            'class' => 'bg-emerald-50 border-emerald-300 text-emerald-950',
            'icon' => 'check',
        ],
        'berlangsung' => [
            'label' => \App\Support\ServiceRequestOptions::visitStatusLabel($visit->status),
            'class' => 'bg-[#24553F]/10 border-[#24553F]/40 text-[#1B4130]',
            'icon' => 'activity',
        ],
        'dibatalkan' => [
            'label' => \App\Support\ServiceRequestOptions::visitStatusLabel($visit->status),
            'class' => 'bg-red-50 border-red-300 text-red-950',
            'icon' => 'x',
        ],
        default => [
            'label' => \App\Support\ServiceRequestOptions::visitStatusLabel($visit->status),
            'class' => 'bg-[#FBF6EE] border-[#D5AD72] text-[#3B2810]',
            'icon' => 'clock',
        ],
    };

    $requestStatusMeta = function (string $status): array {
        return match ($status) {
            'disetujui', 'selesai' => [
                'label' => \App\Support\ServiceRequestOptions::requestStatusLabel($status),
                'class' => 'bg-emerald-50 border-emerald-300 text-emerald-950',
                'icon' => 'check',
            ],
            'diproses' => [
                'label' => \App\Support\ServiceRequestOptions::requestStatusLabel($status),
                'class' => 'bg-[#24553F]/10 border-[#24553F]/40 text-[#1B4130]',
                'icon' => 'activity',
            ],
            'ditolak' => [
                'label' => \App\Support\ServiceRequestOptions::requestStatusLabel($status),
                'class' => 'bg-red-50 border-red-300 text-red-950',
                'icon' => 'x',
            ],
            default => [
                'label' => \App\Support\ServiceRequestOptions::requestStatusLabel($status),
                'class' => 'bg-[#FBF6EE] border-[#D5AD72] text-[#3B2810]',
                'icon' => 'clock',
            ],
        };
    };
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2">
            <a href="{{ route('pendamping.visits.index') }}"
               class="inline-flex items-center gap-2 self-start min-h-12 px-3 -ms-3 rounded-lg text-base font-medium text-[#24553F] hover:bg-slate-100 focus:outline-none focus-visible:ring-[3px] focus-visible:ring-slate-900 focus-visible:ring-offset-2 focus-visible:ring-offset-white transition-colors duration-150 motion-reduce:transition-none">
                <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m15 18-6-6 6-6" />
                </svg>
                <span>Kembali ke daftar kunjungan</span>
            </a>

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <h1 class="text-2xl sm:text-3xl font-semibold text-slate-900 leading-tight">{{ $visit->hospital->name }}</h1>
                    <p class="mt-1 text-base text-slate-700">Pasien: {{ $visit->patient->name }}</p>
                </div>

                <span class="inline-flex items-center self-start sm:self-center gap-2 px-3.5 py-2 rounded-xl border text-base font-semibold {{ $visitStatusMeta['class'] }}">
                    @if ($visitStatusMeta['icon'] === 'check')
                        <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M20 6 9 17l-5-5" />
                        </svg>
                    @elseif ($visitStatusMeta['icon'] === 'activity')
                        <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M22 12h-4l-3 9L9 3l-3 9H2" />
                        </svg>
                    @elseif ($visitStatusMeta['icon'] === 'x')
                        <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10" />
                            <path d="m15 9-6 6" />
                            <path d="m9 9 6 6" />
                        </svg>
                    @else
                        <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10" />
                            <polyline points="12 6 12 12 16 14" />
                        </svg>
                    @endif
                    <span>{{ $visitStatusMeta['label'] }}</span>
                </span>
            </div>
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

            <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-start">
                <div class="md:col-span-7 space-y-6">
                    <section aria-labelledby="info-kunjungan-judul"
                             class="bg-white border border-slate-200 border-l-4 border-l-[#24553F] rounded-2xl p-6 shadow-sm space-y-5">
                        <div class="flex items-center gap-2 border-b border-slate-200 pb-4">
                            <svg class="w-5 h-5 shrink-0 text-[#24553F]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect width="18" height="18" x="3" y="4" rx="2" />
                                <path d="M16 2v4" />
                                <path d="M8 2v4" />
                                <path d="M3 10h18" />
                            </svg>
                            <h2 id="info-kunjungan-judul" class="text-xl font-semibold text-slate-900">Informasi kunjungan</h2>
                        </div>

                        <dl class="space-y-4">
                            <div>
                                <dt class="text-sm font-medium text-slate-600">Rumah sakit</dt>
                                <dd class="mt-1 text-lg font-semibold text-slate-900">
                                    {{ $visit->hospital->name }} ({{ $visit->hospital->city }})
                                </dd>
                                <dd class="mt-0.5 text-base text-slate-700">{{ $visit->hospital->address }}</dd>
                                @if ($visit->hospital->phone)
                                    <dd class="mt-0.5 text-base text-slate-600 tabular-nums">Telepon: {{ $visit->hospital->phone }}</dd>
                                @endif
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-1">
                                <div>
                                    <dt class="text-sm font-medium text-slate-600">Poli tujuan</dt>
                                    <dd class="mt-1 text-lg font-medium text-slate-900">{{ $visit->department ?? 'Kunjungan umum' }}</dd>
                                </div>

                                <div>
                                    <dt class="text-sm font-medium text-slate-600">Waktu kunjungan</dt>
                                    <dd class="mt-1 text-lg font-medium text-slate-900 tabular-nums">
                                        {{ \Illuminate\Support\Carbon::parse($visit->scheduled_at)->format('d-m-Y H:i') }}
                                    </dd>
                                </div>
                            </div>
                        </dl>
                    </section>

                    <section aria-labelledby="permintaan-layanan-judul"
                             class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm space-y-4">
                        <div class="flex items-center gap-2 border-b border-slate-200 pb-4">
                            <svg class="w-5 h-5 shrink-0 text-[#24553F]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 5v14" />
                                <path d="M5 12h14" />
                            </svg>
                            <h2 id="permintaan-layanan-judul" class="text-xl font-semibold text-slate-900">Permintaan layanan</h2>
                        </div>

                        @forelse ($visit->serviceRequests as $sr)
                            @php
                                $srMeta = $requestStatusMeta($sr->status);
                            @endphp
                            <div class="p-4 rounded-xl bg-[#F7F6F2] border border-slate-200 space-y-2">
                                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                                    <p class="text-lg font-semibold text-slate-900">
                                        {{ \App\Support\ServiceRequestOptions::typeLabel($sr->type) }}
                                    </p>

                                    <span class="inline-flex items-center self-start sm:self-center gap-1.5 px-3 py-1 rounded-lg border text-sm sm:text-base font-medium {{ $srMeta['class'] }}">
                                        @if ($srMeta['icon'] === 'check')
                                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M20 6 9 17l-5-5" />
                                            </svg>
                                        @elseif ($srMeta['icon'] === 'activity')
                                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M22 12h-4l-3 9L9 3l-3 9H2" />
                                            </svg>
                                        @elseif ($srMeta['icon'] === 'x')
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
                                        <span>{{ $srMeta['label'] }}</span>
                                    </span>
                                </div>

                                @if ($sr->notes)
                                    <p class="text-base text-slate-700 leading-relaxed">Catatan: {{ $sr->notes }}</p>
                                @endif
                            </div>
                        @empty
                            <p class="text-lg text-slate-700">Tidak ada permintaan layanan tambahan</p>
                        @endforelse
                    </section>
                </div>

                <aside class="md:col-span-5 space-y-6">
                    @if ($visit->hospital->facilities->isNotEmpty())
                        <section aria-labelledby="fasilitas-rs-judul"
                                 class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm space-y-4">
                            <h2 id="fasilitas-rs-judul" class="text-xl font-semibold text-slate-900">Fasilitas rumah sakit tersedia</h2>
                            <ul class="space-y-2.5">
                                @foreach ($visit->hospital->facilities as $facility)
                                    <li class="flex items-start gap-2.5 text-base text-slate-800">
                                        <svg class="w-5 h-5 shrink-0 mt-0.5 text-[#24553F]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M20 6 9 17l-5-5" />
                                        </svg>
                                        <span>{{ $facility->name }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </section>
                    @endif

                    <section aria-labelledby="navigasi-kunjungan-judul"
                             class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm space-y-3">
                        <h2 id="navigasi-kunjungan-judul" class="text-xl font-semibold text-slate-900">Tautan cepat</h2>

                        <a href="{{ route('pendamping.patients.show', $visit->patient) }}"
                           class="w-full inline-flex items-center justify-center gap-2.5 min-h-14 px-6 py-3.5 text-lg font-semibold text-white bg-[#24553F] rounded-xl border-2 border-[#24553F] hover:bg-[#1B4130] focus:outline-none focus-visible:ring-[3px] focus-visible:ring-slate-900 focus-visible:ring-offset-2 focus-visible:ring-offset-white transition-colors duration-150 motion-reduce:transition-none">
                            <span>Lihat profil pasien</span>
                        </a>

                        <a href="{{ route('pendamping.visits.index') }}"
                           class="w-full inline-flex items-center justify-center gap-2.5 min-h-14 px-6 py-3.5 text-lg font-semibold text-slate-900 bg-[#EFECE6] rounded-xl border-2 border-slate-800 hover:bg-slate-200 focus:outline-none focus-visible:ring-[3px] focus-visible:ring-slate-900 focus-visible:ring-offset-2 focus-visible:ring-offset-white transition-colors duration-150 motion-reduce:transition-none">
                            <span>Kembali ke daftar kunjungan</span>
                        </a>
                    </section>
                </aside>
            </div>
        </div>
    </div>
</x-app-layout>
