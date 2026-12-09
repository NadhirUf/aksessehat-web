<x-app-layout>
    <x-slot name="title">Dashboard Pendamping</x-slot>

    <x-slot name="header">
        <h1 class="text-2xl sm:text-3xl font-semibold text-slate-900 leading-tight">
            Dashboard Pendamping
        </h1>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <section class="bg-white border border-slate-300 rounded-xl p-6 shadow-sm space-y-3">
                <p class="text-xl font-semibold text-slate-900">
                    Halo, {{ Auth::user()->name }}
                </p>
                <p class="text-lg text-slate-700 leading-relaxed">
                    Anda masuk sebagai Pendamping Pasien. Kelola data pasien, cara komunikasi mereka, dan jadwal kunjungan rumah sakit.
                </p>
            </section>

            @if ($unreadCount > 0)
                <section class="bg-amber-50 border-2 border-amber-800 rounded-xl p-6 space-y-3">
                    <p class="text-xl font-semibold text-amber-950">
                        Anda punya {{ $unreadCount }} pesan baru
                    </p>
                    <a
                        href="{{ route('pendamping.kunjungan.index') }}"
                        class="inline-flex items-center justify-center min-h-[48px] px-5 py-3 bg-teal-700 text-white text-lg font-semibold rounded-lg hover:bg-teal-800 focus:outline-none focus-visible:ring-4 focus-visible:ring-teal-600 focus-visible:ring-offset-2 transition-colors duration-150"
                    >
                        Buka Kunjungan
                    </a>
                </section>
            @endif

            <section class="bg-white border border-slate-300 rounded-xl p-6 shadow-sm space-y-4">
                <h2 class="text-xl font-semibold text-slate-900">
                    Aksi Utama
                </h2>
                <div class="flex flex-col sm:flex-row flex-wrap gap-4">
                    <a
                        href="{{ route('pendamping.pasien.index') }}"
                        class="inline-flex items-center justify-center gap-2 min-h-[52px] px-6 py-3 bg-teal-700 text-white text-lg font-semibold rounded-lg hover:bg-teal-800 focus:outline-none focus-visible:ring-4 focus-visible:ring-teal-600 focus-visible:ring-offset-2 transition-colors duration-150"
                    >
                        <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <circle cx="9" cy="7" r="4" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2 21v-2a4 4 0 014-4h6a4 4 0 014 4v2" />
                        </svg>
                        <span>Lihat Daftar Pasien</span>
                    </a>

                    <a
                        href="{{ route('pendamping.kunjungan.index') }}"
                        class="inline-flex items-center justify-center gap-2 min-h-[52px] px-6 py-3 bg-teal-700 text-white text-lg font-semibold rounded-lg hover:bg-teal-800 focus:outline-none focus-visible:ring-4 focus-visible:ring-teal-600 focus-visible:ring-offset-2 transition-colors duration-150"
                    >
                        <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <rect x="3" y="4" width="18" height="18" rx="2" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 2v4M8 2v4M3 10h18" />
                        </svg>
                        <span>Kunjungan Saya</span>
                    </a>

                    <a
                        href="{{ route('pendamping.pasien.create') }}"
                        class="inline-flex items-center justify-center gap-2 min-h-[52px] px-6 py-3 bg-white border-2 border-slate-700 text-slate-900 text-lg font-semibold rounded-lg hover:bg-slate-100 focus:outline-none focus-visible:ring-4 focus-visible:ring-teal-600 focus-visible:ring-offset-2 transition-colors duration-150"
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
