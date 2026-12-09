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

            @if (($newMessageCount ?? 0) > 0)
                <x-alert-banner type="warning">
                    Ada {{ $newMessageCount }} pesan baru dalam percakapan ini. Lihat bagian percakapan di bawah.
                </x-alert-banner>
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

                                @can('pasien.service-request.update', $serviceRequest)
                                    <div class="flex flex-col sm:flex-row gap-3 pt-1">
                                        <a
                                            href="{{ route('pasien.layanan.edit', $serviceRequest) }}"
                                            class="inline-flex items-center justify-center min-h-[48px] px-5 py-2.5 bg-white border-2 border-slate-700 text-slate-900 text-lg font-semibold rounded-lg hover:bg-slate-100 focus:outline-none focus-visible:ring-4 focus-visible:ring-teal-600 focus-visible:ring-offset-2 transition-colors duration-150"
                                        >
                                            Ubah Permintaan
                                        </a>
                                        <form
                                            method="POST"
                                            action="{{ route('pasien.layanan.cancel', $serviceRequest) }}"
                                            onsubmit="return confirm('Batalkan permintaan layanan ini?');"
                                        >
                                            @csrf
                                            @method('PATCH')
                                            <x-danger-button class="w-full sm:w-auto min-h-[48px] px-5 py-2.5">
                                                Batalkan Permintaan
                                            </x-danger-button>
                                        </form>
                                    </div>
                                @endcan
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            @can('pasien.service-request.create', $visit)
                <section class="bg-white border border-slate-300 rounded-xl p-6 shadow-sm">
                    <form method="POST" action="{{ route('pasien.kunjungan.layanan.store', $visit) }}" class="space-y-4">
                        @csrf

                        <h2 class="text-xl font-semibold text-slate-900">
                            Ajukan Permintaan Layanan
                        </h2>

                        <div>
                            <x-input-label for="type" value="Jenis Layanan yang Dibutuhkan" class="font-semibold" />
                            <select
                                id="type"
                                name="type"
                                required
                                class="mt-2 block w-full min-h-[48px] text-lg px-4 py-3 border-2 border-slate-500 rounded-lg shadow-sm text-slate-900 bg-white focus:border-teal-700 focus:ring-2 focus:ring-teal-600"
                            >
                                <option value="">-- Pilih layanan --</option>
                                @foreach (\App\Models\ServiceRequest::TYPES as $value => $label)
                                    <option value="{{ $value }}" @selected(old('type') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('type')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="service_notes" value="Catatan (Opsional)" class="font-semibold" />
                            <textarea
                                id="service_notes"
                                name="notes"
                                rows="3"
                                class="mt-2 block w-full min-h-[108px] text-lg px-4 py-3 border-2 border-slate-500 rounded-lg shadow-sm text-slate-900 bg-white placeholder:text-slate-500 focus:border-teal-700 focus:ring-2 focus:ring-teal-600"
                            >{{ old('notes') }}</textarea>
                            <x-input-error :messages="$errors->get('notes')" class="mt-2" />
                        </div>

                        <x-primary-button class="w-full sm:w-auto min-h-[52px] px-6 py-3">
                            Kirim Permintaan
                        </x-primary-button>
                    </form>
                </section>
            @endcan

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
