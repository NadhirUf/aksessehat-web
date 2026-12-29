<x-app-layout>
    <x-slot name="title">Daftar Kunjungan Rumah Sakit</x-slot>

    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h1 class="app-heading text-2xl sm:text-3xl font-bold text-slate-900 leading-tight">
                Daftar Kunjungan Rumah Sakit
            </h1>
            @if ($hasHospital && Auth::user()->hospital_id)
                <a
                    href="{{ route('queue.board', Auth::user()->hospital_id) }}"
                    class="inline-flex items-center justify-center gap-2 min-h-[48px] px-5 py-2.5 rounded-lg bg-white border-2 border-[#115E59] text-[#115E59] text-base font-semibold hover:bg-teal-50 focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2"
                >
                    <span>Layar Antrean Visual</span>
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if (session('error'))
                <x-alert-banner type="error" :message="session('error')" />
            @endif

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
                <form method="GET" action="{{ route('petugas.kunjungan.index') }}" class="flex flex-col sm:flex-row gap-3">
                    @if ($statusFilter)
                        <input type="hidden" name="status" value="{{ $statusFilter }}">
                    @endif
                    <label for="petugas-search" class="sr-only">Cari nama pasien atau kode booking</label>
                    <input
                        id="petugas-search"
                        name="q"
                        type="search"
                        value="{{ $search }}"
                        placeholder="Cari nama pasien atau kode booking..."
                        class="flex-1 min-h-[48px] text-lg px-4 py-2.5 border-2 border-slate-500 rounded-lg text-slate-900 bg-white placeholder:text-slate-500 focus:border-[#115E59] focus:ring-2 focus:ring-[#115E59]"
                    >
                    <button
                        type="submit"
                        class="inline-flex items-center justify-center min-h-[48px] px-6 py-2.5 rounded-lg bg-[#115E59] text-white text-base font-semibold hover:bg-[#0F4F4B] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2"
                    >
                        <span>Cari</span>
                    </button>
                </form>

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
                        @php
                            $isActive = $statusFilter === $value;
                            $params = array_filter(['status' => $value, 'q' => $search !== '' ? $search : null]);
                        @endphp
                        <a
                            href="{{ route('petugas.kunjungan.index', $params) }}"
                            aria-current="{{ $isActive ? 'page' : 'false' }}"
                            class="inline-flex items-center justify-center gap-2 min-h-[48px] px-5 py-2.5 rounded-xl border-2 text-base font-semibold focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2 transition-colors duration-150 {{ $isActive ? 'bg-[#115E59] border-[#115E59] text-white' : 'bg-white border-slate-700 text-slate-900 hover:bg-slate-100' }}"
                        >
                            @if ($isActive)
                                <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                            @else
                                <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9" />
                                </svg>
                            @endif
                            <span>{{ $label }}</span>
                            @if ($isActive)
                                <span class="text-base font-medium">(Dipilih)</span>
                            @endif
                        </a>
                    @endforeach
                </nav>

                @if ($visits->isEmpty())
                    <section class="bg-white border border-[#E2E8F0] rounded-2xl p-6 text-center">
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
                                show-label="Buka Profil & Layanan"
                                :request-summary="'Permintaan layanan menunggu: ' . $visit->pending_service_requests_count"
                            />
                        @endforeach
                    </div>
                @endif
            @endif
        </div>
    </div>
</x-app-layout>
