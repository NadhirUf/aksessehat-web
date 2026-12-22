<x-app-layout>
    <x-slot name="title">Dashboard Petugas Rumah Sakit</x-slot>

    <x-slot name="header">
        <h1 class="app-heading text-2xl sm:text-3xl font-bold text-slate-900 leading-tight">
            Dashboard Petugas Rumah Sakit
        </h1>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <section class="bg-white border border-[#E2E8F0] rounded-2xl p-6 space-y-3">
                <p class="app-heading text-xl font-bold text-slate-900">
                    Halo, {{ Auth::user()->name }}
                </p>
                <p class="text-base sm:text-lg text-slate-800 leading-relaxed">
                    Anda masuk sebagai Petugas Rumah Sakit. Utamakan membaca profil komunikasi pasien terlebih dahulu sebelum memproses layanan atau memulai percakapan.
                </p>
                @if (Auth::user()->hospital)
                    <p class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg bg-teal-50 border border-[#115E59] text-base font-bold text-[#115E59]">
                        <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                        <span>Rumah sakit: {{ Auth::user()->hospital->name }}</span>
                    </p>
                @endif
            </section>

            @if (! $hasHospital)
                <x-alert-banner
                    type="warning"
                    message="Akun Anda belum terhubung ke rumah sakit. Hubungi admin untuk mengatur rumah sakit Anda."
                />
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <section class="bg-white border border-[#E2E8F0] rounded-2xl p-6 space-y-2">
                        <p class="text-lg font-semibold text-slate-700">
                            Kunjungan Terjadwal Hari Ini
                        </p>
                        <p class="text-4xl sm:text-5xl font-bold text-slate-900 tabular-nums">
                            {{ $todayScheduledCount }}
                        </p>
                    </section>

                    <section class="bg-teal-50 border-2 border-[#115E59] rounded-2xl p-6 space-y-2">
                        <p class="text-lg font-semibold text-[#115E59]">
                            Permintaan Layanan Menunggu
                        </p>
                        <p class="text-4xl sm:text-5xl font-bold text-slate-900 tabular-nums">
                            {{ $pendingServiceRequestCount }}
                        </p>
                    </section>
                </div>

                <section aria-labelledby="kunjungan-terdekat-petugas" class="space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <h2 id="kunjungan-terdekat-petugas" class="app-heading text-xl font-bold text-slate-900">
                            Kunjungan Terdekat di Rumah Sakit
                        </h2>
                        <a
                            href="{{ route('petugas.kunjungan.index') }}"
                            class="inline-flex items-center justify-center gap-2 min-h-[48px] px-5 py-2.5 bg-[#115E59] text-white text-base font-semibold rounded-lg hover:bg-[#0F4F4B] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2 transition-colors duration-150"
                        >
                            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <rect x="3" y="4" width="18" height="18" rx="2" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 2v4M8 2v4M3 10h18" />
                            </svg>
                            <span>Lihat Daftar Kunjungan</span>
                        </a>
                    </div>

                    @if ($upcomingVisits->isEmpty())
                        <div class="bg-white border border-[#E2E8F0] rounded-2xl p-6">
                            <p class="text-base sm:text-lg text-slate-800 leading-relaxed">
                                Belum ada kunjungan terjadwal untuk rumah sakit ini.
                            </p>
                        </div>
                    @else
                        <div class="space-y-4">
                            @foreach ($upcomingVisits as $visit)
                                <x-visit-card
                                    :visit="$visit"
                                    :show-url="route('petugas.kunjungan.show', $visit)"
                                    :show-hospital="false"
                                    show-label="Buka Profil &amp; Layanan"
                                    :request-summary="'Permintaan layanan menunggu: ' . $visit->pending_service_requests_count"
                                />
                            @endforeach
                        </div>
                    @endif
                </section>
            @endif
        </div>
    </div>
</x-app-layout>
