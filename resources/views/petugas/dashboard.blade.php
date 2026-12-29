<x-app-layout>
    <x-slot name="title">Dashboard Petugas Rumah Sakit</x-slot>

    <x-slot name="header">
        <div class="space-y-1">
            <h1 class="app-heading text-2xl sm:text-3xl font-bold text-slate-900 leading-tight">
                Dashboard Petugas Rumah Sakit
            </h1>
            <p class="text-base sm:text-lg text-slate-700">
                Ringkasan antrian, profil komunikasi pasien, dan layanan di rumah sakit Anda.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <section aria-labelledby="sapaan-petugas" class="bg-white border border-[#E2E8F0] rounded-2xl p-6 space-y-3">
                <h2 id="sapaan-petugas" class="app-heading text-xl font-bold text-slate-900">
                    Selamat datang, {{ Auth::user()->name }}
                </h2>
                <p class="text-base sm:text-lg text-slate-800 leading-relaxed">
                    Utamakan membaca profil komunikasi pasien terlebih dahulu sebelum memanggil antrian, memproses layanan, atau memulai chat tertulis.
                </p>
                @if ($hospital)
                    <p class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg bg-teal-50 border border-[#115E59] text-base font-bold text-[#115E59]">
                        <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                        <span>Rumah sakit: {{ $hospital->name }}</span>
                    </p>
                @endif
            </section>

            @if (! $hasHospital)
                <x-alert-banner
                    type="warning"
                    message="Akun Anda belum terhubung ke rumah sakit. Hubungi admin untuk mengatur rumah sakit Anda."
                />
            @else
                @if ($unreadCount > 0)
                    <section class="bg-amber-50 border-2 border-amber-800 rounded-2xl p-6 space-y-3">
                        <div class="flex items-center gap-3">
                            <svg class="w-6 h-6 text-amber-950 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <rect x="3" y="5" width="18" height="14" rx="2" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 7l9 6 9-6" />
                            </svg>
                            <p class="text-xl font-bold text-amber-950">
                                Ada {{ $unreadCount }} pesan baru dari pasien / pendamping
                            </p>
                        </div>
                        <a
                            href="{{ route('petugas.kunjungan.index') }}"
                            class="inline-flex items-center justify-center gap-2 min-h-[48px] px-5 py-3 bg-[#115E59] text-white text-base font-semibold rounded-lg hover:bg-[#0F4F4B] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2"
                        >
                            <span>Lihat Kunjungan</span>
                        </a>
                    </section>
                @endif

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <section class="bg-white border border-[#E2E8F0] rounded-2xl p-6 space-y-2">
                        <p class="text-base font-semibold text-slate-700">
                            Kunjungan Terjadwal Hari Ini
                        </p>
                        <p class="text-4xl font-bold text-slate-900 tabular-nums">
                            {{ $todayScheduledCount }}
                        </p>
                    </section>

                    <section class="bg-teal-50 border-2 border-[#115E59] rounded-2xl p-6 space-y-2">
                        <p class="text-base font-semibold text-[#115E59]">
                            Permintaan Layanan Menunggu
                        </p>
                        <p class="text-4xl font-bold text-slate-900 tabular-nums">
                            {{ $pendingServiceRequestCount }}
                        </p>
                    </section>

                    <section class="bg-white border border-[#E2E8F0] rounded-2xl p-6 space-y-2">
                        <p class="text-base font-semibold text-slate-700">
                            Kunjungan Terdaftar
                        </p>
                        <p class="text-4xl font-bold text-slate-900 tabular-nums">
                            {{ $visitCount }}
                        </p>
                    </section>
                </div>

                {{-- Cari cepat dengan kode booking hasil scan / tiket pasien --}}
                <section aria-labelledby="cari-kode-booking" class="bg-white border border-[#E2E8F0] rounded-2xl p-6 space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <div>
                            <h2 id="cari-kode-booking" class="app-heading text-xl font-bold text-slate-900">
                                Cari Kode Booking / Tiket Antrian
                            </h2>
                            <p class="text-base text-slate-700">
                                Ketik kode booking 6 huruf (mis. FTFVHA) atau scan QR pasien lewat kamera HP / Google Scan saat login.
                            </p>
                        </div>

                        <a
                            href="{{ route('queue.board', $hospital) }}"
                            class="inline-flex items-center justify-center gap-2 min-h-[48px] px-4 py-2.5 rounded-lg bg-white border-2 border-[#115E59] text-[#115E59] text-base font-semibold hover:bg-teal-50 focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2 shrink-0"
                        >
                            <span>Layar Antrean Visual</span>
                        </a>
                    </div>

                    <form method="GET" action="{{ route('petugas.kunjungan.lookup') }}" class="flex flex-col sm:flex-row gap-3">
                        <label for="kode" class="sr-only">Kode booking</label>
                        <input
                            id="kode"
                            name="kode"
                            type="text"
                            maxlength="12"
                            placeholder="Masukkan kode booking (contoh: FTFVHA)"
                            class="flex-1 min-h-[48px] text-lg px-4 py-2.5 border-2 border-slate-500 rounded-lg text-slate-900 bg-white placeholder:text-slate-500 uppercase focus:border-[#115E59] focus:ring-2 focus:ring-[#115E59]"
                        >
                        <button
                            type="submit"
                            class="inline-flex items-center justify-center gap-2 min-h-[48px] px-6 py-2.5 rounded-lg bg-[#115E59] text-white text-base font-semibold hover:bg-[#0F4F4B] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2"
                        >
                            <span>Buka Kunjungan</span>
                        </button>
                    </form>
                </section>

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
                                    show-label="Buka Profil & Layanan"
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
