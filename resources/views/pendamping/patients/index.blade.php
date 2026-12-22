<x-app-layout>
    <x-slot name="title">Daftar Pasien Saya</x-slot>

    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h1 class="text-2xl sm:text-3xl font-semibold text-slate-900 leading-tight">
                Daftar Pasien Saya
            </h1>
            <a
                href="{{ route('pendamping.pasien.create') }}"
                class="inline-flex items-center justify-center gap-2 min-h-[48px] px-5 py-3 bg-teal-700 text-white text-lg font-semibold rounded-lg hover:bg-teal-800 focus:outline-none focus-visible:ring-4 focus-visible:ring-teal-600 focus-visible:ring-offset-2 transition-colors duration-150"
            >
                <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14" />
                </svg>
                <span>Tambah Pasien</span>
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <x-alert-banner type="status" :message="session('status')" />
            @endif

            @if ($patients->isEmpty())
                <section class="bg-white border border-slate-300 rounded-xl p-8 text-center space-y-4 shadow-sm">
                    <h2 class="text-xl font-semibold text-slate-900">
                        Belum ada data pasien
                    </h2>
                    <p class="text-lg text-slate-700 leading-relaxed">
                        Tambahkan pasien agar petugas rumah sakit tahu cara berkomunikasi yang sesuai.
                    </p>
                    <div>
                        <a
                            href="{{ route('pendamping.pasien.create') }}"
                            class="inline-flex items-center justify-center gap-2 min-h-[52px] px-6 py-3 bg-teal-700 text-white text-lg font-semibold rounded-lg hover:bg-teal-800 focus:outline-none focus-visible:ring-4 focus-visible:ring-teal-600 focus-visible:ring-offset-2 transition-colors duration-150"
                        >
                            Tambah Pasien Pertama
                        </a>
                    </div>
                </section>
            @else
                <div class="space-y-4">
                    @foreach ($patients as $patient)
                        @php
                            $profile = $patient->communicationProfile;
                            $disabilities = collect($profile?->disability_types ?? [])
                                ->map(fn ($item) => \App\Models\CommunicationProfile::DISABILITY_TYPES[$item] ?? $item);
                            $methods = collect($profile?->preferred_methods ?? [])
                                ->map(fn ($item) => \App\Models\CommunicationProfile::PREFERRED_METHODS[$item] ?? $item);
                        @endphp
                        <article class="bg-white border border-slate-300 rounded-xl p-5 sm:p-6 shadow-sm space-y-4">
                            <div>
                                <h2 class="text-xl font-semibold text-slate-900">
                                    {{ $patient->name }}
                                </h2>
                                @if ($patient->birth_date)
                                    <p class="mt-1 text-base text-slate-700 tabular-nums">
                                        Tanggal lahir: {{ $patient->birth_date->format('d-m-Y') }}
                                    </p>
                                @endif
                            </div>

                            @if ($profile)
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 bg-slate-50 border border-slate-200 rounded-lg p-4 text-lg text-slate-900">
                                    <div>
                                        <p class="text-base font-medium text-slate-600">Disabilitas</p>
                                        <p class="font-medium leading-relaxed">
                                            {{ $disabilities->isNotEmpty() ? $disabilities->implode(', ') : '-' }}
                                        </p>
                                    </div>
                                    <div>
                                        <p class="text-base font-medium text-slate-600">Cara komunikasi</p>
                                        <p class="font-medium leading-relaxed">
                                            {{ $methods->isNotEmpty() ? $methods->implode(', ') : '-' }}
                                        </p>
                                    </div>
                                </div>
                            @endif

                            <div class="flex flex-col sm:flex-row gap-3 pt-1">
                                <a
                                    href="{{ route('pendamping.pasien.show', $patient) }}"
                                    class="inline-flex items-center justify-center min-h-[48px] px-5 py-3 bg-teal-700 text-white text-lg font-semibold rounded-lg hover:bg-teal-800 focus:outline-none focus-visible:ring-4 focus-visible:ring-teal-600 focus-visible:ring-offset-2 transition-colors duration-150"
                                >
                                    Lihat Detail
                                </a>
                                <a
                                    href="{{ route('pendamping.pasien.edit', $patient) }}"
                                    class="inline-flex items-center justify-center min-h-[48px] px-5 py-3 bg-white border-2 border-slate-700 text-slate-900 text-lg font-semibold rounded-lg hover:bg-slate-100 focus:outline-none focus-visible:ring-4 focus-visible:ring-teal-600 focus-visible:ring-offset-2 transition-colors duration-150"
                                >
                                    Ubah Data
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
