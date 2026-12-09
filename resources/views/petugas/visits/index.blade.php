<x-app-layout>
    <x-slot name="title">Daftar Kunjungan Rumah Sakit</x-slot>

    <x-slot name="header">
        <h1 class="text-2xl sm:text-3xl font-semibold text-slate-900 leading-tight">
            Daftar Kunjungan Rumah Sakit
        </h1>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if (! $hasHospital)
                <x-alert-banner type="warning">
                    <p class="text-xl font-semibold">
                        Akun Anda belum terhubung ke rumah sakit.
                    </p>
                    <p class="mt-2 text-lg leading-relaxed">
                        Daftar kunjungan tidak dapat ditampilkan sebelum admin menetapkan rumah sakit untuk akun Anda.
                    </p>
                </x-alert-banner>
            @else
                <nav aria-label="Filter status kunjungan" class="flex flex-wrap gap-3">
                    @php
                        $filters = [
                            null => 'Semua',
                            \App\Models\Visit::STATUS_TERJADWAL => 'Terjadwal',
                            \App\Models\Visit::STATUS_SELESAI => 'Selesai',
                            \App\Models\Visit::STATUS_DIBATALKAN => 'Dibatalkan',
                        ];
                    @endphp
                    @foreach ($filters as $value => $label)
                        @php $isActive = $statusFilter === $value; @endphp
                        <a
                            href="{{ route('petugas.kunjungan.index', $value ? ['status' => $value] : []) }}"
                            aria-current="{{ $isActive ? 'page' : 'false' }}"
                            class="inline-flex items-center justify-center min-h-[48px] px-5 py-2.5 rounded-xl border-2 text-lg font-semibold focus:outline-none focus-visible:ring-4 focus-visible:ring-teal-600 focus-visible:ring-offset-2 transition-colors duration-150 {{ $isActive ? 'bg-teal-700 border-teal-700 text-white' : 'bg-white border-slate-700 text-slate-900 hover:bg-slate-100' }}"
                        >
                            <span>{{ $label }}</span>
                            @if ($isActive)
                                <span class="ms-2 text-base font-medium">(Dipilih)</span>
                            @endif
                        </a>
                    @endforeach
                </nav>

                @if ($visits->isEmpty())
                    <section class="bg-white border border-slate-300 rounded-xl p-6 text-center shadow-sm">
                        <p class="text-xl font-semibold text-slate-900">
                            Belum ada kunjungan untuk filter ini.
                        </p>
                    </section>
                @else
                    <div class="space-y-4">
                        @foreach ($visits as $visit)
                            <x-visit-card
                                :visit="$visit"
                                :show-url="route('petugas.kunjungan.show', $visit)"
                                :show-hospital="false"
                                :request-summary="'Permintaan layanan menunggu: ' . $visit->pending_service_requests_count"
                            />
                        @endforeach
                    </div>
                @endif
            @endif
        </div>
    </div>
</x-app-layout>
