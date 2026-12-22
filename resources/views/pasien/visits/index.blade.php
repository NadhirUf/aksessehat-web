<x-app-layout>
    <x-slot name="title">Kunjungan Saya</x-slot>

    <x-slot name="header">
        <h1 class="text-2xl sm:text-3xl font-semibold text-slate-900 leading-tight">
            Kunjungan Saya
        </h1>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if (! $hasPatientProfile)
                <x-alert-banner type="warning">
                    Data profil pasien tidak ditemukan. Hubungi pendamping Anda.
                </x-alert-banner>
            @elseif ($visits->isEmpty())
                <section class="bg-white border border-slate-300 rounded-xl p-8 text-center space-y-3 shadow-sm">
                    <h2 class="text-xl font-semibold text-slate-900">
                        Belum ada jadwal kunjungan
                    </h2>
                    <p class="text-lg text-slate-700 leading-relaxed">
                        Pendamping Anda akan membuatkan jadwal kunjungan rumah sakit.
                    </p>
                </section>
            @else
                <div class="space-y-4">
                    @foreach ($visits as $visit)
                        <x-visit-card
                            :visit="$visit"
                            :show-url="route('pasien.kunjungan.show', $visit)"
                            :show-patient="false"
                            show-label="Buka Detail & Pesan"
                        />
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
