<x-app-layout>
    <x-slot name="title">Dashboard Pasien</x-slot>

    <x-slot name="header">
        <h1 class="app-heading text-2xl sm:text-3xl font-bold text-slate-900 leading-tight">
            Dashboard Pasien
        </h1>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <x-alert-banner type="status" :message="session('status')" />
            @endif

            <section class="bg-white border border-[#E2E8F0] rounded-2xl p-6 space-y-2">
                <p class="app-heading text-xl font-bold text-slate-900">
                    Halo, {{ Auth::user()->name }}
                </p>
                <p class="text-base sm:text-lg text-slate-800 leading-relaxed">
                    Anda masuk sebagai Pasien AksesSehat. Dari sini Anda bisa menunjukkan tiket QR antrian, melihat ruangan dan dokter tujuan, melaporkan rasa sakit secara visual, dan berkomunikasi tertulis tanpa suara.
                </p>
                @if ($patient && $patient->caregivers->isNotEmpty())
                    <p class="text-base font-semibold text-[#115E59]">
                        Pendamping Anda: {{ $patient->caregivers->pluck('name')->implode(', ') }}
                    </p>
                @endif
            </section>

            @if (! $hasPatientProfile)
                <x-alert-banner type="warning">
                    Data profil pasien belum terhubung ke akun ini. Hubungi pendamping Anda.
                </x-alert-banner>
            @else
                {{-- Banner panggilan ruangan real-time tanpa suara --}}
                @if ($primaryVisit && $primaryVisit->queue_status === \App\Models\Visit::QUEUE_DIPANGGIL)
                    <section role="status" class="bg-teal-50 border-4 border-[#115E59] rounded-2xl p-6 space-y-4">
                        <div class="flex items-start gap-3">
                            <svg class="w-7 h-7 text-[#115E59] shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                            <div class="space-y-1">
                                <p class="text-xl font-bold text-[#115E59]">
                                    Giliran Anda Dipanggil (No. Antrian {{ $primaryVisit->queue_number ?? '-' }})!
                                </p>
                                <p class="text-lg text-slate-900">
                                    Silakan menuju <strong>{{ $primaryVisit->room_name ?: ($primaryVisit->department ?: 'Ruang Poli') }}</strong> untuk menemui <strong>{{ $primaryVisit->doctor_name ?: 'Dokter Poli' }}</strong>.
                                </p>
                            </div>
                        </div>

                        <a
                            href="{{ $primaryVisit->roomGuideUrl() }}"
                            class="inline-flex items-center justify-center gap-2 min-h-[48px] px-5 py-3 rounded-lg bg-[#115E59] text-white text-base font-semibold hover:bg-[#0F4F4B] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2"
                        >
                            <span>Buka Panduan Menuju Ruangan Dokter</span>
                        </a>
                    </section>
                @endif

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
                            href="{{ $primaryVisit ? route('pasien.kunjungan.show', $primaryVisit) . '#percakapan-tertulis' : route('pasien.kunjungan.index') }}"
                            class="inline-flex items-center justify-center gap-2 min-h-[48px] px-5 py-3 bg-[#115E59] text-white text-base font-semibold rounded-lg hover:bg-[#0F4F4B] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2 transition-colors duration-150"
                        >
                            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8m-8 4h5m-7 5l-3 2V5a2 2 0 012-2h14a2 2 0 012 2v12a2 2 0 01-2 2H6z" />
                            </svg>
                            <span>Buka Percakapan Sekarang</span>
                        </a>
                    </section>
                @endif

                {{-- Mode Buka HP di Rumah Sakit (jika ada kunjungan terjadwal) --}}
                @if ($primaryVisit)
                    <section aria-labelledby="mode-cepat-pasien" class="bg-teal-50 border-2 border-[#115E59] rounded-2xl p-6 space-y-5">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                            <div>
                                <p class="text-base font-bold text-[#115E59]">Akses Cepat di Rumah Sakit</p>
                                <h2 id="mode-cepat-pasien" class="app-heading text-xl font-bold text-slate-900">
                                    {{ $primaryVisit->hospital->name }} — {{ $primaryVisit->department }}
                                </h2>
                                <p class="text-base text-slate-800 tabular-nums">
                                    No. Antrian: <strong>{{ $primaryVisit->queue_number ?? '-' }}</strong> ({{ $primaryVisit->booking_code }}) • Estimasi {{ $primaryVisit->estimatedWindowLabel() }}
                                </p>
                            </div>
                            <span class="inline-flex items-center gap-2 self-start px-3.5 py-2 rounded-lg bg-white border-2 border-[#115E59] text-base font-bold text-[#115E59]">
                                <span>{{ $primaryVisit->queueLabel() }}</span>
                            </span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                            <a
                                href="{{ $primaryVisit->ticketUrl() }}"
                                class="inline-flex items-center justify-center gap-2 min-h-[52px] px-4 py-3 rounded-xl bg-[#115E59] text-white text-base font-semibold hover:bg-[#0F4F4B] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2 text-center"
                            >
                                <span>Tiket QR Antrian</span>
                            </a>

                            <a
                                href="{{ $primaryVisit->roomGuideUrl() }}"
                                class="inline-flex items-center justify-center gap-2 min-h-[52px] px-4 py-3 rounded-xl bg-white border-2 border-[#115E59] text-[#115E59] text-base font-semibold hover:bg-teal-100 focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2 text-center"
                            >
                                <span>Ruangan &amp; Dokter</span>
                            </a>

                            <a
                                href="#pemilih-keluhan"
                                class="inline-flex items-center justify-center gap-2 min-h-[52px] px-4 py-3 rounded-xl bg-white border-2 border-slate-700 text-slate-900 text-base font-semibold hover:bg-slate-100 focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2 text-center"
                            >
                                <span>Pilih Rasa Sakit</span>
                            </a>

                            <form method="POST" action="{{ route('pasien.kunjungan.pesan.store', $primaryVisit) }}">
                                @csrf
                                <input type="hidden" name="body" value="[Kedatangan Pasien] Saya sudah tiba di rumah sakit (No. Antrian {{ $primaryVisit->queue_number ?? '-' }}, Kode {{ $primaryVisit->booking_code }}) dan membutuhkan bantuan komunikasi sesuai profil.">
                                <button
                                    type="submit"
                                    class="w-full inline-flex items-center justify-center gap-2 min-h-[52px] px-4 py-3 rounded-xl bg-white border-2 border-slate-700 text-slate-900 text-base font-semibold hover:bg-slate-100 focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2 text-center"
                                >
                                    <span>Saya Sudah Tiba di RS</span>
                                </button>
                            </form>
                        </div>
                    </section>

                    {{-- Pemilih Rasa Sakit Visual langsung di Dashboard Pasien --}}
                    <x-pain-selector
                        :visit="$primaryVisit"
                        :action="route('pasien.kunjungan.pesan.store', $primaryVisit)"
                        :can-send="$primaryVisit->status === \App\Models\Visit::STATUS_TERJADWAL"
                        :profile="$patient->communicationProfile"
                        :patient-name="$patient->name"
                        title="Laporkan Rasa Sakit / Keluhan ke Dokter"
                    />
                @endif

                <section class="bg-white border border-[#E2E8F0] rounded-2xl p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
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
                        :patient-name="$patient->name"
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
