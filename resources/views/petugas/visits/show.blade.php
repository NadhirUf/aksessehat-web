<x-app-layout>
    <x-slot name="title">Detail Kunjungan Pasien</x-slot>

    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h1 class="text-2xl sm:text-3xl font-semibold text-slate-900 leading-tight">
                Detail Kunjungan Pasien
            </h1>
            <a
                href="{{ route('petugas.kunjungan.index') }}"
                class="inline-flex items-center justify-center min-h-[48px] px-5 py-3 bg-white border-2 border-slate-700 text-slate-900 text-lg font-semibold rounded-lg hover:bg-slate-100 focus:outline-none focus-visible:ring-4 focus-visible:ring-teal-600 focus-visible:ring-offset-2 transition-colors duration-150"
            >
                Kembali ke Daftar
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <x-alert-banner type="status" :message="session('status')" />
            @endif

            <!-- 1. Identitas Pasien & Jadwal -->
            <section class="bg-white border border-slate-300 rounded-xl p-5 sm:p-6 shadow-sm space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                    <div class="space-y-1">
                        <p class="text-lg font-medium text-slate-600">Nama Pasien</p>
                        <h2 class="text-2xl font-semibold text-slate-900">{{ $visit->patient->name }}</h2>
                        @if ($visit->patient->birth_date)
                            <p class="text-lg text-slate-700 tabular-nums">
                                Tanggal lahir: {{ $visit->patient->birth_date->format('d-m-Y') }}
                            </p>
                        @endif
                    </div>
                    <x-status-badge :status="$visit->status" :label="$visit->statusLabel()" />
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="bg-slate-50 border border-slate-200 rounded-lg p-4 space-y-1">
                        <p class="text-lg font-medium text-slate-600">Poli / Layanan</p>
                        <p class="text-lg font-semibold text-slate-900">{{ $visit->department ?: '-' }}</p>
                    </div>
                    <div class="bg-slate-50 border border-slate-200 rounded-lg p-4 space-y-1">
                        <p class="text-lg font-medium text-slate-600">Jadwal Kunjungan</p>
                        <p class="text-lg font-semibold text-slate-900 tabular-nums">
                            {{ $visit->scheduled_at->format('d-m-Y H:i') }}
                        </p>
                    </div>
                </div>

                @if ($visit->notes)
                    <div class="bg-slate-50 border border-slate-200 rounded-lg p-4 space-y-1">
                        <p class="text-lg font-medium text-slate-600">Catatan Kunjungan</p>
                        <p class="text-lg text-slate-900 leading-relaxed whitespace-pre-line">{{ $visit->notes }}</p>
                    </div>
                @endif
            </section>

            <!-- 2. Profil Komunikasi Pasien (Mencolok & Jelas) -->
            <x-communication-profile-card
                :profile="$visit->patient->communicationProfile"
                title="Profil Komunikasi Pasien"
            />

            <!-- 3. Permintaan Layanan -->
            <section class="bg-white border border-slate-300 rounded-xl p-6 shadow-sm space-y-5">
                <h2 class="text-xl font-semibold text-slate-900">
                    Permintaan Layanan Pendukung
                </h2>

                @if ($visit->serviceRequests->isEmpty())
                    <p class="text-lg text-slate-700 leading-relaxed">
                        Belum ada permintaan layanan untuk kunjungan ini.
                    </p>
                @else
                    <div class="space-y-4">
                        @foreach ($visit->serviceRequests as $serviceRequest)
                            <div class="border-2 border-slate-300 bg-slate-50 rounded-xl p-4 sm:p-5 space-y-3">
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

                                @if ($serviceRequest->handler)
                                    <p class="text-lg text-slate-700">
                                        Ditangani oleh: {{ $serviceRequest->handler->name }}
                                    </p>
                                @endif

                                @can('petugas.service-request.transition', [$serviceRequest, 'proses'])
                                    <form method="POST" action="{{ route('petugas.layanan.action', $serviceRequest) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="action" value="proses">
                                        <x-primary-button class="w-full sm:w-auto min-h-[52px] px-6 py-3 text-lg">
                                            Proses Layanan
                                        </x-primary-button>
                                    </form>
                                @endcan

                                @can('petugas.service-request.transition', [$serviceRequest, 'selesaikan'])
                                    <form method="POST" action="{{ route('petugas.layanan.action', $serviceRequest) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="action" value="selesaikan">
                                        <button
                                            type="submit"
                                            class="inline-flex items-center justify-center w-full sm:w-auto min-h-[52px] px-6 py-3 bg-emerald-700 border border-transparent rounded-lg font-semibold text-lg text-white hover:bg-emerald-800 focus:outline-none focus-visible:ring-4 focus-visible:ring-teal-600 focus-visible:ring-offset-2 transition-colors duration-150"
                                        >
                                            Selesaikan Layanan
                                        </button>
                                    </form>
                                @endcan
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            <!-- 4. Percakapan & Frasa Cepat -->
            <x-visit-conversation
                :visit="$visit"
                :phrase-templates="$phraseTemplates"
                :action="route('petugas.kunjungan.pesan.store', $visit)"
                :can-send="auth()->user()->can('petugas.visit.message', $visit)"
                title="Percakapan Tertulis"
                empty-text="Belum ada pesan. Kirim pesan teks atau pilih frasa cepat di bawah."
                placeholder="Tulis pesan singkat dan jelas untuk pasien atau pendamping..."
            />

            <!-- 5. Tandai Kunjungan Selesai (Dipisah Jelas) -->
            @can('petugas.visit.complete', $visit)
                <section class="bg-white border-2 border-slate-400 rounded-xl p-6 shadow-sm space-y-4">
                    <div class="space-y-1">
                        <h2 class="text-xl font-semibold text-slate-900">
                            Selesaikan Kunjungan
                        </h2>
                        <p class="text-lg text-slate-700 leading-relaxed">
                            Tekan tombol di bawah hanya jika seluruh pemeriksaan pasien sudah selesai.
                        </p>
                    </div>

                    <form method="POST" action="{{ route('petugas.kunjungan.complete', $visit) }}"
                          onsubmit="return confirm('Tandai kunjungan ini sudah selesai?');">
                        @csrf
                        @method('PATCH')
                        <button
                            type="submit"
                            class="inline-flex items-center justify-center w-full sm:w-auto min-h-[52px] px-6 py-3 bg-slate-900 border border-transparent rounded-lg font-semibold text-lg text-white hover:bg-slate-800 focus:outline-none focus-visible:ring-4 focus-visible:ring-teal-600 focus-visible:ring-offset-2 transition-colors duration-150"
                        >
                            Tandai Kunjungan Selesai
                        </button>
                    </form>
                </section>
            @endcan
        </div>
    </div>
</x-app-layout>
