<x-app-layout>
    <x-slot name="title">Dashboard Petugas Rumah Sakit</x-slot>

    <x-slot name="header">
        <h1 class="text-2xl sm:text-3xl font-semibold text-slate-900 leading-tight">
            Dashboard Petugas Rumah Sakit
        </h1>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <section class="bg-white border border-slate-300 rounded-xl p-6 shadow-sm space-y-3">
                <p class="text-xl font-semibold text-slate-900">
                    Halo, {{ Auth::user()->name }}
                </p>
                <p class="text-lg text-slate-700 leading-relaxed">
                    Anda masuk sebagai Petugas Rumah Sakit.
                </p>
                @if (Auth::user()->hospital)
                    <p class="text-lg font-semibold text-teal-900">
                        Rumah sakit: {{ Auth::user()->hospital->name }}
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
                    <section class="bg-white border border-slate-300 rounded-xl p-6 shadow-sm space-y-2">
                        <p class="text-lg font-semibold text-slate-700">
                            Kunjungan Terjadwal Hari Ini
                        </p>
                        <p class="text-4xl sm:text-5xl font-semibold text-slate-900 tabular-nums">
                            {{ $todayScheduledCount }}
                        </p>
                    </section>

                    <section class="bg-white border border-slate-300 rounded-xl p-6 shadow-sm space-y-2">
                        <p class="text-lg font-semibold text-slate-700">
                            Permintaan Layanan Menunggu
                        </p>
                        <p class="text-4xl sm:text-5xl font-semibold text-slate-900 tabular-nums">
                            {{ $pendingServiceRequestCount }}
                        </p>
                    </section>
                </div>
            @endif

            <div>
                <a
                    href="{{ route('petugas.kunjungan.index') }}"
                    class="inline-flex items-center justify-center w-full sm:w-auto min-h-[52px] px-6 py-3 bg-teal-700 text-white text-lg font-semibold rounded-lg hover:bg-teal-800 focus:outline-none focus-visible:ring-4 focus-visible:ring-teal-600 focus-visible:ring-offset-2 transition-colors duration-150"
                >
                    Lihat Daftar Kunjungan
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
