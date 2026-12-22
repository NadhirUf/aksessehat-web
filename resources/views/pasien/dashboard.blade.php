<x-app-layout>
    <x-slot name="title">Dashboard Pasien</x-slot>

    <x-slot name="header">
        <h1 class="app-heading text-2xl sm:text-3xl font-bold text-slate-900 leading-tight">
            Dashboard Pasien
        </h1>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <section class="bg-white border border-[#E2E8F0] rounded-2xl p-6 space-y-2">
                <p class="app-heading text-xl font-bold text-slate-900">
                    Halo, {{ Auth::user()->name }}
                </p>
                <p class="text-base sm:text-lg text-slate-800 leading-relaxed">
                    Anda masuk sebagai Pasien AksesSehat. Di sini Anda dapat melihat jadwal kunjungan rumah sakit, menunjukkan profil komunikasi ke petugas, serta berkirim pesan tertulis.
                </p>
            </section>

            @if (! $hasPatientProfile)
                <x-alert-banner type="warning">
                    Data profil pasien belum terhubung ke akun ini. Hubungi pendamping Anda.
                </x-alert-banner>
            @else
                <section class="bg-teal-50 border-2 border-[#115E59] rounded-2xl p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div class="space-y-1">
                        <p class="text-lg font-semibold text-[#115E59]">
                            Kunjungan Terjadwal Anda
                        </p>
                        <p class="text-4xl font-bold text-slate-900 tabular-nums">
                            {{ $scheduledCount }}
                        </p>
                    </div>

                    <a
                        href="{{ route('pasien.kunjungan.index') }}"
                        class="inline-flex items-center justify-center gap-2 min-h-[52px] px-6 py-3 bg-[#115E59] text-white text-base font-semibold rounded-lg hover:bg-[#0F4F4B] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2 transition-colors duration-150"
                    >
                        <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <rect x="3" y="4" width="18" height="18" rx="2" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 2v4M8 2v4M3 10h18" />
                        </svg>
                        <span>Lihat Kunjungan Saya</span>
                    </a>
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
                            href="{{ route('pasien.kunjungan.index') }}"
                            class="inline-flex items-center justify-center gap-2 min-h-[48px] px-5 py-3 bg-[#115E59] text-white text-base font-semibold rounded-lg hover:bg-[#0F4F4B] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2 transition-colors duration-150"
                        >
                            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8m-8 4h5m-7 5l-3 2V5a2 2 0 012-2h14a2 2 0 012 2v12a2 2 0 01-2 2H6z" />
                            </svg>
                            <span>Buka Kunjungan</span>
                        </a>
                    </section>
                @endif

                {{-- Kunjungan Terdekat --}}
                <section aria-labelledby="kunjungan-terdekat-pasien" class="space-y-4">
                    <h2 id="kunjungan-terdekat-pasien" class="app-heading text-xl font-bold text-slate-900">
                        Kunjungan Terdekat Saya
                    </h2>

                    @if ($upcomingVisits->isEmpty())
                        <div class="bg-white border border-[#E2E8F0] rounded-2xl p-6">
                            <p class="text-base sm:text-lg text-slate-800 leading-relaxed">
                                Belum ada kunjungan terjadwal saat ini.
                            </p>
                        </div>
                    @else
                        <div class="space-y-4">
                            @foreach ($upcomingVisits as $visit)
                                <x-visit-card
                                    :visit="$visit"
                                    :show-url="route('pasien.kunjungan.show', $visit)"
                                    :show-patient="false"
                                    show-label="Buka Kunjungan & Chat"
                                />
                            @endforeach
                        </div>
                    @endif
                </section>

                {{-- Kartu Profil Komunikasi Siap-Tunjuk --}}
                @if ($patient?->communicationProfile)
                    <x-communication-profile-card
                        :profile="$patient->communicationProfile"
                        title="Kartu Profil Komunikasi Saya"
                    />
                @endif
            @endif

            <div class="flex flex-col sm:flex-row gap-4">
                <a
                    href="{{ route('pasien.kunjungan.index') }}"
                    class="inline-flex items-center justify-center gap-2 min-h-[52px] px-6 py-3 bg-[#115E59] text-white text-base font-semibold rounded-lg hover:bg-[#0F4F4B] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2 transition-colors duration-150"
                >
                    <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <rect x="3" y="4" width="18" height="18" rx="2" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 2v4M8 2v4M3 10h18" />
                    </svg>
                    <span>Lihat Kunjungan Saya</span>
                </a>

                <a
                    href="{{ route('profile.edit') }}"
                    class="inline-flex items-center justify-center gap-2 min-h-[52px] px-6 py-3 bg-white border-2 border-slate-700 text-slate-900 text-base font-semibold rounded-lg hover:bg-slate-100 focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2 transition-colors duration-150"
                >
                    <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <circle cx="12" cy="8" r="4" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 20c0-4 3.6-7 8-7s8 3 8 7" />
                    </svg>
                    <span>Profil dan Kata Sandi</span>
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
