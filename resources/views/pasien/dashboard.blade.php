<x-app-layout>
    <x-slot name="title">Dashboard Pasien</x-slot>

    <x-slot name="header">
        <h1 class="text-2xl sm:text-3xl font-semibold text-slate-900 leading-tight">
            Dashboard Pasien
        </h1>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <section class="bg-white border border-slate-300 rounded-xl p-6 shadow-sm space-y-2">
                <p class="text-xl font-semibold text-slate-900">
                    Halo, {{ Auth::user()->name }}
                </p>
                <p class="text-lg text-slate-700 leading-relaxed">
                    Anda masuk sebagai Pasien AksesSehat. Di sini Anda dapat melihat jadwal kunjungan rumah sakit dan berkirim pesan dengan petugas atau pendamping.
                </p>
            </section>

            @if (! $hasPatientProfile)
                <x-alert-banner type="warning">
                    Data profil pasien belum terhubung ke akun ini. Hubungi pendamping Anda.
                </x-alert-banner>
            @else
                <section class="bg-teal-50/70 border-2 border-teal-700 rounded-xl p-6 space-y-2">
                    <p class="text-lg font-medium text-teal-950">
                        Kunjungan Terjadwal Anda
                    </p>
                    <p class="text-4xl font-semibold text-slate-900 tabular-nums">
                        {{ $scheduledCount }}
                    </p>
                </section>

                @if ($unreadCount > 0)
                    <section class="bg-amber-50 border-2 border-amber-800 rounded-xl p-6 space-y-3">
                        <p class="text-xl font-semibold text-amber-950">
                            Anda punya {{ $unreadCount }} pesan baru
                        </p>
                        <a
                            href="{{ route('pasien.kunjungan.index') }}"
                            class="inline-flex items-center justify-center min-h-[48px] px-5 py-3 bg-teal-700 text-white text-lg font-semibold rounded-lg hover:bg-teal-800 focus:outline-none focus-visible:ring-4 focus-visible:ring-teal-600 focus-visible:ring-offset-2 transition-colors duration-150"
                        >
                            Buka Kunjungan
                        </a>
                    </section>
                @endif
            @endif

            <div class="flex flex-col sm:flex-row gap-4">
                <a
                    href="{{ route('pasien.kunjungan.index') }}"
                    class="inline-flex items-center justify-center gap-2 min-h-[52px] px-6 py-3 bg-teal-700 text-white text-lg font-semibold rounded-lg hover:bg-teal-800 focus:outline-none focus-visible:ring-4 focus-visible:ring-teal-600 focus-visible:ring-offset-2 transition-colors duration-150"
                >
                    <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <rect x="3" y="4" width="18" height="18" rx="2" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 2v4M8 2v4M3 10h18" />
                    </svg>
                    <span>Lihat Kunjungan Saya</span>
                </a>

                <a
                    href="{{ route('profile.edit') }}"
                    class="inline-flex items-center justify-center gap-2 min-h-[52px] px-6 py-3 bg-white border-2 border-slate-700 text-slate-900 text-lg font-semibold rounded-lg hover:bg-slate-100 focus:outline-none focus-visible:ring-4 focus-visible:ring-teal-600 focus-visible:ring-offset-2 transition-colors duration-150"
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
