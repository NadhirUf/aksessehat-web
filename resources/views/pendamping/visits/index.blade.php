<x-app-layout>
    <x-slot name="title">Kunjungan Saya</x-slot>

    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h1 class="text-2xl sm:text-3xl font-semibold text-slate-900 leading-tight">
                Kunjungan Saya
            </h1>
            <a
                href="{{ route('pendamping.kunjungan.create') }}"
                class="inline-flex items-center justify-center gap-2 min-h-[48px] px-5 py-3 bg-teal-700 text-white text-lg font-semibold rounded-lg hover:bg-teal-800 focus:outline-none focus-visible:ring-4 focus-visible:ring-teal-600 focus-visible:ring-offset-2 transition-colors duration-150"
            >
                <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14" />
                </svg>
                <span>Buat Kunjungan</span>
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <x-alert-banner type="status" :message="session('status')" />
            @endif

            @if ($visits->isEmpty())
                <section class="bg-white border border-slate-300 rounded-xl p-8 text-center space-y-4 shadow-sm">
                    <h2 class="text-xl font-semibold text-slate-900">
                        Belum ada jadwal kunjungan
                    </h2>
                    <p class="text-lg text-slate-700 leading-relaxed">
                        Buat jadwal kunjungan rumah sakit untuk pasien yang Anda dampingi.
                    </p>
                    <div>
                        <a
                            href="{{ route('pendamping.kunjungan.create') }}"
                            class="inline-flex items-center justify-center min-h-[52px] px-6 py-3 bg-teal-700 text-white text-lg font-semibold rounded-lg hover:bg-teal-800 focus:outline-none focus-visible:ring-4 focus-visible:ring-teal-600 focus-visible:ring-offset-2 transition-colors duration-150"
                        >
                            Buat Kunjungan Baru
                        </a>
                    </div>
                </section>
            @else
                <div class="space-y-4">
                    @foreach ($visits as $visit)
                        <x-visit-card
                            :visit="$visit"
                            :show-url="route('pendamping.kunjungan.show', $visit)"
                            :edit-url="$visit->canBeModifiedByCaregiver() ? route('pendamping.kunjungan.edit', $visit) : null"
                            :show-patient="true"
                            show-label="Lihat Detail"
                        />
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
