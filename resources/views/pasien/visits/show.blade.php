<x-app-layout>
    <x-slot name="title">Detail Kunjungan</x-slot>

    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h1 class="text-2xl sm:text-3xl font-semibold text-slate-900 leading-tight">
                Detail Kunjungan
            </h1>
            <a
                href="{{ route('pasien.kunjungan.index') }}"
                class="inline-flex items-center justify-center min-h-[48px] px-5 py-3 bg-white border-2 border-slate-700 text-slate-900 text-lg font-semibold rounded-lg hover:bg-slate-100 focus:outline-none focus-visible:ring-4 focus-visible:ring-teal-600 focus-visible:ring-offset-2 transition-colors duration-150"
            >
                Kembali ke Daftar
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <x-alert-banner type="status" :message="session('status')" />
            @endif

            <!-- Informasi Kunjungan -->
            <section class="bg-white border border-slate-300 rounded-xl p-6 shadow-sm space-y-5">
                <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                    <div class="space-y-1">
                        <p class="text-base font-medium text-slate-600">Rumah sakit</p>
                        <h2 class="text-2xl font-semibold text-slate-900">
                            {{ $visit->hospital->name }} ({{ $visit->hospital->city }})
                        </h2>
                    </div>
                    <x-status-badge :status="$visit->status" :label="$visit->statusLabel()" />
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="bg-slate-50 border border-slate-200 rounded-lg p-4 space-y-1">
                        <p class="text-base font-medium text-slate-600">Poli atau layanan</p>
                        <p class="text-lg font-semibold text-slate-900">{{ $visit->department ?: '-' }}</p>
                    </div>
                    <div class="bg-slate-50 border border-slate-200 rounded-lg p-4 space-y-1">
                        <p class="text-base font-medium text-slate-600">Jadwal kunjungan</p>
                        <p class="text-lg font-semibold text-slate-900 tabular-nums">
                            {{ $visit->scheduled_at->format('d-m-Y H:i') }}
                        </p>
                    </div>
                </div>

                @if ($visit->notes)
                    <div class="bg-slate-50 border border-slate-200 rounded-lg p-4 space-y-1">
                        <p class="text-base font-medium text-slate-600">Catatan kunjungan</p>
                        <p class="text-lg text-slate-900 leading-relaxed whitespace-pre-line">{{ $visit->notes }}</p>
                    </div>
                @endif
            </section>

            <!-- Profil Komunikasi (Hanya Baca) -->
            <x-communication-profile-card
                :profile="$visit->patient->communicationProfile"
                title="Profil Komunikasi Saya"
            />

            <!-- Permintaan Layanan (Hanya Baca) -->
            <section class="bg-white border border-slate-300 rounded-xl p-6 shadow-sm space-y-4">
                <h2 class="text-xl font-semibold text-slate-900">
                    Permintaan Layanan Pendukung
                </h2>

                @if ($visit->serviceRequests->isEmpty())
                    <p class="text-lg text-slate-700 leading-relaxed">
                        Belum ada permintaan layanan untuk kunjungan ini.
                    </p>
                @else
                    <div class="space-y-3">
                        @foreach ($visit->serviceRequests as $serviceRequest)
                            <div class="border border-slate-300 bg-slate-50 rounded-xl p-4 space-y-2">
                                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                                    <p class="text-lg font-semibold text-slate-900">
                                        {{ $serviceRequest->typeLabel() }}
                                    </p>
                                    <x-status-badge :status="$serviceRequest->status" :label="$serviceRequest->statusLabel()" />
                                </div>
                                @if ($serviceRequest->notes)
                                    <p class="text-lg text-slate-800 leading-relaxed whitespace-pre-line">
                                        Catatan: {{ $serviceRequest->notes }}
                                    </p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            <!-- Percakapan & Frasa Cepat -->
            <x-visit-conversation
                :visit="$visit"
                :phrase-templates="$phraseTemplates"
                :action="route('pasien.kunjungan.pesan.store', $visit)"
                :can-send="$visit->status === \App\Models\Visit::STATUS_TERJADWAL"
                title="Percakapan Tertulis"
                empty-text="Belum ada pesan. Pilih frasa cepat atau tulis pesan di bawah."
                placeholder="Tulis pesan singkat untuk petugas atau pendamping..."
            />
        </div>
    </div>
</x-app-layout>
