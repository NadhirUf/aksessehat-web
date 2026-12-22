<x-app-layout>
    <x-slot name="title">Dashboard Admin</x-slot>

    <x-slot name="header">
        <h1 class="text-2xl sm:text-3xl font-semibold text-slate-900 leading-tight">
            Dashboard Admin
        </h1>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <section class="bg-white border border-slate-300 rounded-xl p-6 shadow-sm space-y-2">
                <p class="text-xl font-semibold text-slate-900">
                    Halo, {{ Auth::user()->name }}
                </p>
                <p class="text-base sm:text-lg text-slate-700 leading-relaxed">
                    Kelola rumah sakit, akun petugas, dan frasa cepat AksesSehat.
                </p>
            </section>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <section class="bg-white border border-slate-300 rounded-xl p-6 shadow-sm space-y-2">
                    <p class="text-base font-semibold text-slate-700">
                        Jumlah Rumah Sakit
                    </p>
                    <p class="text-4xl font-semibold text-slate-900 tabular-nums">
                        {{ $hospitalCount }}
                    </p>
                    <a
                        href="{{ route('admin.rumah-sakit.index') }}"
                        class="inline-flex items-center min-h-[44px] text-base font-semibold text-teal-800 underline hover:text-teal-900 focus:outline-none focus-visible:ring-4 focus-visible:ring-teal-600 focus-visible:ring-offset-2 rounded"
                    >
                        Kelola Rumah Sakit
                    </a>
                </section>

                <section class="bg-white border border-slate-300 rounded-xl p-6 shadow-sm space-y-2">
                    <p class="text-base font-semibold text-slate-700">
                        Jumlah Petugas Rumah Sakit
                    </p>
                    <p class="text-4xl font-semibold text-slate-900 tabular-nums">
                        {{ $petugasCount }}
                    </p>
                    <a
                        href="{{ route('admin.petugas.index') }}"
                        class="inline-flex items-center min-h-[44px] text-base font-semibold text-teal-800 underline hover:text-teal-900 focus:outline-none focus-visible:ring-4 focus-visible:ring-teal-600 focus-visible:ring-offset-2 rounded"
                    >
                        Kelola Petugas
                    </a>
                </section>

                <section class="bg-white border border-slate-300 rounded-xl p-6 shadow-sm space-y-2">
                    <p class="text-base font-semibold text-slate-700">
                        Jumlah Pendamping
                    </p>
                    <p class="text-4xl font-semibold text-slate-900 tabular-nums">
                        {{ $pendampingCount }}
                    </p>
                    <a
                        href="{{ route('admin.pendamping.index') }}"
                        class="inline-flex items-center min-h-[44px] text-base font-semibold text-teal-800 underline hover:text-teal-900 focus:outline-none focus-visible:ring-4 focus-visible:ring-teal-600 focus-visible:ring-offset-2 rounded"
                    >
                        Kelola Pendamping
                    </a>
                </section>

                <section class="bg-white border border-slate-300 rounded-xl p-6 shadow-sm space-y-2">
                    <p class="text-base font-semibold text-slate-700">
                        Jumlah Pasien (Akun)
                    </p>
                    <p class="text-4xl font-semibold text-slate-900 tabular-nums">
                        {{ $pasienCount }}
                    </p>
                    <a
                        href="{{ route('admin.pasien.index') }}"
                        class="inline-flex items-center min-h-[44px] text-base font-semibold text-teal-800 underline hover:text-teal-900 focus:outline-none focus-visible:ring-4 focus-visible:ring-teal-600 focus-visible:ring-offset-2 rounded"
                    >
                        Kelola Pasien
                    </a>
                </section>

                <section class="bg-white border border-slate-300 rounded-xl p-6 shadow-sm space-y-2 sm:col-span-2 lg:col-span-2">
                    <p class="text-base font-semibold text-slate-700">
                        Jumlah Kunjungan
                    </p>
                    <p class="text-4xl font-semibold text-slate-900 tabular-nums">
                        {{ $visitCount }}
                    </p>
                </section>
            </div>

            <section class="bg-white border border-slate-300 rounded-xl p-6 shadow-sm space-y-4">
                <h2 class="text-xl font-semibold text-slate-900">
                    Menu Kelola
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <a
                        href="{{ route('admin.rumah-sakit.index') }}"
                        class="inline-flex items-center justify-center min-h-[52px] px-5 py-3 bg-teal-700 text-white text-lg font-semibold rounded-lg hover:bg-teal-800 focus:outline-none focus-visible:ring-4 focus-visible:ring-teal-600 focus-visible:ring-offset-2 transition-colors duration-150 text-center"
                    >
                        Kelola Rumah Sakit
                    </a>
                    <a
                        href="{{ route('admin.petugas.index') }}"
                        class="inline-flex items-center justify-center min-h-[52px] px-5 py-3 bg-teal-700 text-white text-lg font-semibold rounded-lg hover:bg-teal-800 focus:outline-none focus-visible:ring-4 focus-visible:ring-teal-600 focus-visible:ring-offset-2 transition-colors duration-150 text-center"
                    >
                        Kelola Petugas
                    </a>
                    <a
                        href="{{ route('admin.frasa.index') }}"
                        class="inline-flex items-center justify-center min-h-[52px] px-5 py-3 bg-teal-700 text-white text-lg font-semibold rounded-lg hover:bg-teal-800 focus:outline-none focus-visible:ring-4 focus-visible:ring-teal-600 focus-visible:ring-offset-2 transition-colors duration-150 text-center"
                    >
                        Kelola Frasa Cepat ({{ $phraseCount }})
                    </a>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
