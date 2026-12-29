<x-app-layout>
    <x-slot name="title">Detail Kunjungan</x-slot>

    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h1 class="app-heading text-2xl sm:text-3xl font-bold text-slate-900 leading-tight">
                Detail Kunjungan
            </h1>
            <a
                href="{{ route('pasien.kunjungan.index') }}"
                class="inline-flex items-center justify-center gap-2 min-h-[48px] px-5 py-3 bg-white border-2 border-slate-700 text-slate-900 text-base font-semibold rounded-lg hover:bg-slate-100 focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2 transition-colors duration-150"
            >
                <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
                <span>Kembali ke Daftar</span>
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <x-alert-banner type="status" :message="session('status')" />
            @endif

            @if (($newMessageCount ?? 0) > 0)
                <x-alert-banner type="warning">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <span>Ada {{ $newMessageCount }} pesan baru dalam percakapan ini.</span>
                        <a
                            href="#percakapan-tertulis"
                            class="inline-flex items-center justify-center gap-2 min-h-[48px] px-4 py-2 rounded-lg bg-[#115E59] text-white text-base font-semibold hover:bg-[#0F4F4B] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2 shrink-0"
                        >
                            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                            </svg>
                            <span>Lompat ke Percakapan</span>
                        </a>
                    </div>
                </x-alert-banner>
            @endif

            {{-- Navigasi lompat cepat agar mudah di layar 360px --}}
            <nav aria-label="Lompat cepat di halaman kunjungan" class="flex flex-wrap gap-2">
                <a
                    href="#ringkasan-kunjungan"
                    class="inline-flex items-center gap-2 min-h-[48px] px-4 py-2 rounded-lg bg-white border border-slate-300 text-base font-semibold text-slate-900 hover:bg-slate-100 focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2"
                >
                    <span>Ringkasan</span>
                </a>
                <a
                    href="#tiket-antrian-heading-{{ $visit->id }}"
                    class="inline-flex items-center gap-2 min-h-[48px] px-4 py-2 rounded-lg bg-white border border-slate-300 text-base font-semibold text-slate-900 hover:bg-slate-100 focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2"
                >
                    <span>Tiket QR</span>
                </a>
                <a
                    href="#pemilih-keluhan"
                    class="inline-flex items-center gap-2 min-h-[48px] px-4 py-2 rounded-lg bg-white border border-slate-300 text-base font-semibold text-slate-900 hover:bg-slate-100 focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2"
                >
                    <span>Pilih Rasa Sakit</span>
                </a>
                <a
                    href="#profil-komunikasi"
                    class="inline-flex items-center gap-2 min-h-[48px] px-4 py-2 rounded-lg bg-white border border-slate-300 text-base font-semibold text-slate-900 hover:bg-slate-100 focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2"
                >
                    <span>Profil Komunikasi</span>
                </a>
                <a
                    href="#permintaan-layanan"
                    class="inline-flex items-center gap-2 min-h-[48px] px-4 py-2 rounded-lg bg-white border border-slate-300 text-base font-semibold text-slate-900 hover:bg-slate-100 focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2"
                >
                    <span>Layanan</span>
                </a>
                <a
                    href="#percakapan-tertulis"
                    class="inline-flex items-center gap-2 min-h-[48px] px-4 py-2 rounded-lg bg-[#115E59] text-white text-base font-semibold hover:bg-[#0F4F4B] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2"
                >
                    <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8m-8 4h5m-7 5l-3 2V5a2 2 0 012-2h14a2 2 0 012 2v12a2 2 0 01-2 2H6z" />
                    </svg>
                    <span>Chat &amp; Frasa Cepat</span>
                </a>
            </nav>

            <!-- Informasi Kunjungan -->
            <section id="ringkasan-kunjungan" class="bg-white border border-[#E2E8F0] rounded-2xl p-6 space-y-5">
                <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                    <div class="space-y-1">
                        <p class="text-base font-medium text-slate-600">Rumah sakit</p>
                        <h2 class="text-2xl font-bold text-slate-900">
                            {{ $visit->hospital->name }} ({{ $visit->hospital->city }})
                        </h2>
                    </div>
                    <x-status-badge :status="$visit->status" :label="$visit->statusLabel()" />
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="bg-[#FAFAF8] border border-[#E2E8F0] rounded-xl p-4 space-y-1">
                        <p class="text-base font-medium text-slate-600">Poli atau layanan</p>
                        <p class="text-lg font-semibold text-slate-900">{{ $visit->department ?: '-' }}</p>
                    </div>
                    <div class="bg-[#FAFAF8] border border-[#E2E8F0] rounded-xl p-4 space-y-1">
                        <p class="text-base font-medium text-slate-600">Jadwal kunjungan</p>
                        <p class="text-lg font-semibold text-slate-900 tabular-nums">
                            {{ $visit->scheduled_at->format('d-m-Y H:i') }}
                        </p>
                    </div>
                </div>

                @if ($visit->notes)
                    <div class="bg-[#FAFAF8] border border-[#E2E8F0] rounded-xl p-4 space-y-1">
                        <p class="text-base font-medium text-slate-600">Catatan kunjungan</p>
                        <p class="text-lg text-slate-900 leading-relaxed whitespace-pre-line">{{ $visit->notes }}</p>
                    </div>
                @endif
            </section>

            <!-- Tiket Pendaftaran & QR Antrian -->
            <x-visit-ticket-card :visit="$visit" />

            <!-- Pemilih Rasa Sakit Visual -->
            <x-pain-selector
                :visit="$visit"
                :action="route('pasien.kunjungan.pesan.store', $visit)"
                :can-send="$visit->status === \App\Models\Visit::STATUS_TERJADWAL"
                :profile="$visit->patient->communicationProfile"
                :patient-name="$visit->patient->name"
            />

            <!-- Profil Komunikasi (Siap-Tunjuk) -->
            <x-communication-profile-card
                id="profil-komunikasi"
                :profile="$visit->patient->communicationProfile"
                :patient-name="$visit->patient->name"
                title="Profil Komunikasi Saya"
            />

            <!-- Permintaan Layanan -->
            <section id="permintaan-layanan" class="bg-white border border-[#E2E8F0] rounded-2xl p-6 space-y-4">
                <h2 class="text-xl font-bold text-slate-900">
                    Permintaan Layanan Pendukung
                </h2>

                @if ($visit->serviceRequests->isEmpty())
                    <p class="text-lg text-slate-700 leading-relaxed">
                        Belum ada permintaan layanan untuk kunjungan ini.
                    </p>
                @else
                    <div class="space-y-3">
                        @foreach ($visit->serviceRequests as $serviceRequest)
                            <div class="border border-slate-300 bg-[#FAFAF8] rounded-xl p-4 space-y-2">
                                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                                    <p class="text-lg font-bold text-slate-900">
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
                                    <div class="flex flex-col sm:flex-row flex-wrap gap-3 pt-1">
                                        <a
                                            href="{{ route('pasien.layanan.edit', $serviceRequest) }}"
                                            class="inline-flex items-center justify-center gap-2 min-h-[48px] px-5 py-2.5 bg-white border-2 border-slate-700 text-slate-900 text-base font-semibold rounded-lg hover:bg-slate-100 focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2 transition-colors duration-150"
                                        >
                                            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                            <span>Ubah Permintaan</span>
                                        </a>
                                        <x-confirm-action
                                            :action="route('pasien.layanan.cancel', $serviceRequest)"
                                            method="PATCH"
                                            button-text="Batalkan Permintaan"
                                            confirm-title="Batalkan Permintaan Layanan?"
                                            confirm-message="Permintaan layanan {{ $serviceRequest->typeLabel() }} akan dibatalkan."
                                            confirm-label="Ya, Batalkan"
                                            button-class="w-full sm:w-auto min-h-[48px] px-5 py-2.5"
                                        />
                                    </div>
                                @endcan
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            @can('pasien.service-request.create', $visit)
                <section class="bg-white border border-[#E2E8F0] rounded-2xl p-6">
                    <form method="POST" action="{{ route('pasien.kunjungan.layanan.store', $visit) }}" class="space-y-4">
                        @csrf

                        <h2 class="text-xl font-bold text-slate-900">
                            Ajukan Permintaan Layanan
                        </h2>

                        <div>
                            <x-input-label for="type" value="Jenis Layanan yang Dibutuhkan" class="font-semibold" />
                            <select
                                id="type"
                                name="type"
                                required
                                class="mt-2 block w-full min-h-[48px] text-lg px-4 py-3 border-2 border-slate-500 rounded-lg shadow-sm text-slate-900 bg-white focus:border-[#115E59] focus:ring-2 focus:ring-[#115E59]"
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
                                class="mt-2 block w-full min-h-[108px] text-lg px-4 py-3 border-2 border-slate-500 rounded-lg shadow-sm text-slate-900 bg-white placeholder:text-slate-500 focus:border-[#115E59] focus:ring-2 focus:ring-[#115E59]"
                            >{{ old('notes') }}</textarea>
                            <x-input-error :messages="$errors->get('notes')" class="mt-2" />
                        </div>

                        <x-primary-button class="w-full sm:w-auto min-h-[52px] px-6 py-3 gap-2">
                            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14" />
                            </svg>
                            <span>Kirim Permintaan</span>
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
