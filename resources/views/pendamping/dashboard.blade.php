<x-app-layout>
    <x-slot name="title">Dashboard Pendamping</x-slot>

    <x-slot name="header">
        <h1 class="app-heading text-2xl sm:text-3xl font-bold text-slate-900 leading-tight">
            Dashboard Pendamping
        </h1>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <section class="bg-white border border-[#E2E8F0] rounded-2xl p-6 space-y-3">
                <p class="app-heading text-xl font-bold text-slate-900">
                    Halo, {{ Auth::user()->name }}
                </p>
                <p class="text-base sm:text-lg text-slate-800 leading-relaxed">
                    Anda masuk sebagai Pendamping Pasien. Ikuti 3 langkah ringkas di bawah ini untuk menyiapkan profil komunikasi, jadwal kunjungan, dan komunikasi tertulis di rumah sakit.
                </p>
            </section>

            @if ($unreadCount > 0)
                <section class="bg-amber-50 border-2 border-amber-800 rounded-2xl p-6 space-y-3">
                    <div class="flex items-center gap-3">
                        <svg class="w-6 h-6 text-amber-950 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <rect x="3" y="5" width="18" height="14" rx="2" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 7l9 6 9-6" />
                        </svg>
                        <p class="text-xl font-bold text-amber-950">
                            Anda punya {{ $unreadCount }} pesan baru
                        </p>
                    </div>
                    <a
                        href="{{ route('pendamping.kunjungan.index') }}"
                        class="inline-flex items-center justify-center gap-2 min-h-[48px] px-5 py-3 bg-[#115E59] text-white text-base font-semibold rounded-lg hover:bg-[#0F4F4B] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2 transition-colors duration-150"
                    >
                        <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8m-8 4h5m-7 5l-3 2V5a2 2 0 012-2h14a2 2 0 012 2v12a2 2 0 01-2 2H6z" />
                        </svg>
                        <span>Buka Kunjungan</span>
                    </a>
                </section>
            @endif

            {{-- Panduan 3 langkah untuk alur jelas --}}
            @php
                $step1Done = $patientCount > 0 && $profileCount > 0;
                $step2Done = $scheduledCount > 0;
                $step3Done = $serviceRequestCount > 0;
            @endphp
            <section aria-labelledby="panduan-pendamping-heading" class="bg-white border border-[#E2E8F0] rounded-2xl p-6 space-y-5">
                <h2 id="panduan-pendamping-heading" class="app-heading text-xl font-bold text-slate-900">
                    Panduan 3 Langkah
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    {{-- Langkah 1 --}}
                    <div class="rounded-xl p-5 flex flex-col justify-between gap-4 {{ $step1Done ? 'bg-teal-50 border-2 border-[#115E59]' : 'bg-[#FAFAF8] border-2 border-slate-400' }}">
                        <div class="space-y-2">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-base font-bold text-[#115E59]">Langkah 1</span>
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md border text-base font-semibold {{ $step1Done ? 'bg-white border-[#115E59] text-[#115E59]' : 'bg-white border-slate-400 text-slate-900' }}">
                                    @if ($step1Done)
                                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                        </svg>
                                        <span>Selesai</span>
                                    @else
                                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <circle cx="12" cy="12" r="9" />
                                        </svg>
                                        <span>Mulai di sini</span>
                                    @endif
                                </span>
                            </div>
                            <h3 class="app-heading text-lg font-bold text-slate-900">
                                Data Pasien &amp; Profil Komunikasi
                            </h3>
                            <p class="text-base text-slate-800 leading-relaxed">
                                {{ $patientCount }} pasien terdaftar ({{ $profileCount }} punya profil komunikasi).
                            </p>
                        </div>

                        <a
                            href="{{ $patientCount > 0 ? route('pendamping.pasien.index') : route('pendamping.pasien.create') }}"
                            class="inline-flex items-center justify-center gap-2 min-h-[48px] px-4 py-2.5 rounded-lg bg-[#115E59] text-white text-base font-semibold hover:bg-[#0F4F4B] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2 transition-colors duration-150"
                        >
                            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14" />
                            </svg>
                            <span>{{ $patientCount > 0 ? 'Kelola Pasien' : 'Tambah Pasien' }}</span>
                        </a>
                    </div>

                    {{-- Langkah 2 --}}
                    <div class="rounded-xl p-5 flex flex-col justify-between gap-4 {{ $step2Done ? 'bg-teal-50 border-2 border-[#115E59]' : 'bg-[#FAFAF8] border-2 border-slate-400' }}">
                        <div class="space-y-2">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-base font-bold text-[#115E59]">Langkah 2</span>
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md border text-base font-semibold {{ $step2Done ? 'bg-white border-[#115E59] text-[#115E59]' : 'bg-white border-slate-400 text-slate-900' }}">
                                    @if ($step2Done)
                                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                        </svg>
                                        <span>Selesai</span>
                                    @else
                                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <circle cx="12" cy="12" r="9" />
                                        </svg>
                                        <span>{{ $step1Done ? 'Berikutnya' : 'Menunggu' }}</span>
                                    @endif
                                </span>
                            </div>
                            <h3 class="app-heading text-lg font-bold text-slate-900">
                                Buat Jadwal Kunjungan RS
                            </h3>
                            <p class="text-base text-slate-800 leading-relaxed">
                                {{ $scheduledCount }} kunjungan terjadwal saat ini.
                            </p>
                        </div>

                        @if ($patientCount > 0)
                            <a
                                href="{{ route('pendamping.kunjungan.create') }}"
                                class="inline-flex items-center justify-center gap-2 min-h-[48px] px-4 py-2.5 rounded-lg bg-[#115E59] text-white text-base font-semibold hover:bg-[#0F4F4B] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2 transition-colors duration-150"
                            >
                                <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <rect x="3" y="4" width="18" height="18" rx="2" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 2v4M8 2v4M3 10h18" />
                                </svg>
                                <span>Buat Kunjungan</span>
                            </a>
                        @else
                            <p class="text-base font-medium text-slate-700">
                                Tambahkan pasien pada Langkah 1 terlebih dahulu.
                            </p>
                        @endif
                    </div>

                    {{-- Langkah 3 --}}
                    <div class="rounded-xl p-5 flex flex-col justify-between gap-4 {{ $step3Done ? 'bg-teal-50 border-2 border-[#115E59]' : 'bg-[#FAFAF8] border-2 border-slate-400' }}">
                        <div class="space-y-2">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-base font-bold text-[#115E59]">Langkah 3</span>
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md border text-base font-semibold {{ $step3Done ? 'bg-white border-[#115E59] text-[#115E59]' : 'bg-white border-slate-400 text-slate-900' }}">
                                    @if ($step3Done)
                                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                        </svg>
                                        <span>Siap</span>
                                    @else
                                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <circle cx="12" cy="12" r="9" />
                                        </svg>
                                        <span>{{ $step2Done ? 'Berikutnya' : 'Menunggu' }}</span>
                                    @endif
                                </span>
                            </div>
                            <h3 class="app-heading text-lg font-bold text-slate-900">
                                Ajukan Layanan &amp; Chat
                            </h3>
                            <p class="text-base text-slate-800 leading-relaxed">
                                {{ $serviceRequestCount }} permintaan layanan aktif diajukan.
                            </p>
                        </div>

                        <a
                            href="{{ $upcomingVisits->isNotEmpty() ? route('pendamping.kunjungan.show', $upcomingVisits->first()) : route('pendamping.kunjungan.index') }}"
                            class="inline-flex items-center justify-center gap-2 min-h-[48px] px-4 py-2.5 rounded-lg bg-white border-2 border-slate-700 text-slate-900 text-base font-semibold hover:bg-slate-100 focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2 transition-colors duration-150"
                        >
                            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8m-8 4h5m-7 5l-3 2V5a2 2 0 012-2h14a2 2 0 012 2v12a2 2 0 01-2 2H6z" />
                            </svg>
                            <span>{{ $upcomingVisits->isNotEmpty() ? 'Buka Layanan & Chat' : 'Lihat Kunjungan' }}</span>
                        </a>
                    </div>
                </div>
            </section>

            {{-- Kunjungan Terdekat --}}
            <section aria-labelledby="kunjungan-terdekat-pendamping" class="space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <h2 id="kunjungan-terdekat-pendamping" class="app-heading text-xl font-bold text-slate-900">
                        Kunjungan Terdekat
                    </h2>
                    <a
                        href="{{ route('pendamping.kunjungan.index') }}"
                        class="inline-flex items-center gap-2 min-h-[48px] px-3 py-2 text-base font-semibold text-[#115E59] underline underline-offset-4 rounded-lg hover:text-[#0F4F4B] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2"
                    >
                        <span>Lihat Semua Kunjungan</span>
                    </a>
                </div>

                @if ($upcomingVisits->isEmpty())
                    <div class="bg-white border border-[#E2E8F0] rounded-2xl p-6 space-y-3">
                        <p class="text-base sm:text-lg text-slate-800 leading-relaxed">
                            Belum ada kunjungan rumah sakit yang dijadwalkan.
                        </p>
                        @if ($patientCount > 0)
                            <a
                                href="{{ route('pendamping.kunjungan.create') }}"
                                class="inline-flex items-center justify-center gap-2 min-h-[48px] px-5 py-3 bg-[#115E59] text-white text-base font-semibold rounded-lg hover:bg-[#0F4F4B] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2"
                            >
                                <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14" />
                                </svg>
                                <span>Buat Kunjungan Pertama</span>
                            </a>
                        @endif
                    </div>
                @else
                    <div class="space-y-4">
                        @foreach ($upcomingVisits as $visit)
                            <x-visit-card
                                :visit="$visit"
                                :show-url="route('pendamping.kunjungan.show', $visit)"
                                :edit-url="$visit->canBeModifiedByCaregiver() ? route('pendamping.kunjungan.edit', $visit) : null"
                                show-label="Buka Kunjungan & Chat"
                            />
                        @endforeach
                    </div>
                @endif
            </section>

            {{-- Aksi Utama --}}
            <section class="bg-white border border-[#E2E8F0] rounded-2xl p-6 space-y-4">
                <h2 class="app-heading text-xl font-bold text-slate-900">
                    Aksi Utama
                </h2>
                <div class="flex flex-col sm:flex-row flex-wrap gap-4">
                    <a
                        href="{{ route('pendamping.pasien.index') }}"
                        class="inline-flex items-center justify-center gap-2 min-h-[52px] px-6 py-3 bg-[#115E59] text-white text-base font-semibold rounded-lg hover:bg-[#0F4F4B] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2 transition-colors duration-150"
                    >
                        <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <circle cx="9" cy="7" r="4" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2 21v-2a4 4 0 014-4h6a4 4 0 014 4v2" />
                        </svg>
                        <span>Lihat Daftar Pasien</span>
                    </a>

                    <a
                        href="{{ route('pendamping.kunjungan.index') }}"
                        class="inline-flex items-center justify-center gap-2 min-h-[52px] px-6 py-3 bg-[#115E59] text-white text-base font-semibold rounded-lg hover:bg-[#0F4F4B] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2 transition-colors duration-150"
                    >
                        <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <rect x="3" y="4" width="18" height="18" rx="2" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 2v4M8 2v4M3 10h18" />
                        </svg>
                        <span>Kunjungan Saya</span>
                    </a>

                    <a
                        href="{{ route('pendamping.pasien.create') }}"
                        class="inline-flex items-center justify-center gap-2 min-h-[52px] px-6 py-3 bg-white border-2 border-slate-700 text-slate-900 text-base font-semibold rounded-lg hover:bg-slate-100 focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2 transition-colors duration-150"
                    >
                        <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14" />
                        </svg>
                        <span>Tambah Pasien</span>
                    </a>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
