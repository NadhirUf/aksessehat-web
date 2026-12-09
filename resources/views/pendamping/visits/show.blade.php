<x-app-layout>
    <x-slot name="title">Detail Kunjungan</x-slot>

    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h1 class="text-2xl sm:text-3xl font-semibold text-slate-900 leading-tight">
                Detail Kunjungan
            </h1>
            <a
                href="{{ route('pendamping.kunjungan.index') }}"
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

            @if (session('error'))
                <x-alert-banner type="error" :message="session('error')" />
            @endif

            @if (($newMessageCount ?? 0) > 0)
                <x-alert-banner type="warning">
                    Ada {{ $newMessageCount }} pesan baru dalam percakapan ini. Lihat bagian percakapan di bawah.
                </x-alert-banner>
            @endif

            <section class="bg-white border border-slate-300 rounded-xl p-6 shadow-sm space-y-5">
                <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                    <div class="space-y-1">
                        <p class="text-base font-medium text-slate-600">Pasien</p>
                        <h2 class="text-2xl font-semibold text-slate-900">{{ $visit->patient->name }}</h2>
                    </div>
                    <x-status-badge :status="$visit->status" :label="$visit->statusLabel()" />
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="bg-slate-50 border border-slate-200 rounded-lg p-4 space-y-1">
                        <p class="text-base font-medium text-slate-600">Rumah sakit</p>
                        <p class="text-lg font-semibold text-slate-900">
                            {{ $visit->hospital->name }} ({{ $visit->hospital->city }})
                        </p>
                    </div>

                    <div class="bg-slate-50 border border-slate-200 rounded-lg p-4 space-y-1">
                        <p class="text-base font-medium text-slate-600">Poli atau layanan</p>
                        <p class="text-lg font-semibold text-slate-900">{{ $visit->department ?: '-' }}</p>
                    </div>

                    <div class="bg-slate-50 border border-slate-200 rounded-lg p-4 space-y-1 sm:col-span-2">
                        <p class="text-base font-medium text-slate-600">Jadwal kunjungan</p>
                        <p class="text-lg font-semibold text-slate-900 tabular-nums">
                            {{ $visit->scheduled_at->format('d-m-Y H:i') }}
                        </p>
                    </div>
                </div>

                <div class="bg-slate-50 border border-slate-200 rounded-lg p-4 space-y-1">
                    <p class="text-base font-medium text-slate-600">Catatan singkat</p>
                    <p class="text-lg text-slate-900 leading-relaxed whitespace-pre-line">
                        {{ $visit->notes ?: 'Tidak ada catatan.' }}
                    </p>
                </div>

                @if ($visit->canBeModifiedByCaregiver())
                    <div class="flex flex-col sm:flex-row gap-4 pt-2">
                        <a
                            href="{{ route('pendamping.kunjungan.edit', $visit) }}"
                            class="inline-flex items-center justify-center min-h-[52px] px-6 py-3 bg-teal-700 text-white text-lg font-semibold rounded-lg hover:bg-teal-800 focus:outline-none focus-visible:ring-4 focus-visible:ring-teal-600 focus-visible:ring-offset-2 transition-colors duration-150"
                        >
                            Ubah Kunjungan
                        </a>

                        <form
                            method="POST"
                            action="{{ route('pendamping.kunjungan.cancel', $visit) }}"
                            onsubmit="return confirm('Batalkan kunjungan ini?');"
                        >
                            @csrf
                            @method('PATCH')
                            <x-danger-button class="w-full sm:w-auto min-h-[52px] px-6 py-3">
                                Batalkan Kunjungan
                            </x-danger-button>
                        </form>
                    </div>
                @endif
                @can('delete', $visit)
                    <form
                        method="POST"
                        action="{{ route('pendamping.kunjungan.destroy', $visit) }}"
                        onsubmit="return confirm('Hapus kunjungan ini secara permanen?');"
                    >
                        @csrf
                        @method('DELETE')
                        <x-danger-button class="w-full sm:w-auto min-h-[52px] px-6 py-3">
                            Hapus Kunjungan
                        </x-danger-button>
                    </form>
                @endcan
            </section>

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
                            <div class="border border-slate-300 bg-slate-50 rounded-xl p-4 space-y-3">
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

                                @can('update', $serviceRequest)
                                    <a
                                        href="{{ route('pendamping.layanan.edit', $serviceRequest) }}"
                                        class="inline-flex items-center justify-center min-h-[48px] px-5 py-2.5 bg-white border-2 border-slate-700 text-slate-900 text-lg font-semibold rounded-lg hover:bg-slate-100 focus:outline-none focus-visible:ring-4 focus-visible:ring-teal-600 focus-visible:ring-offset-2 transition-colors duration-150"
                                    >
                                        Ubah Permintaan
                                    </a>
                                @endcan
                                @if ($serviceRequest->canBeCancelledByCaregiver())
                                    <form
                                        method="POST"
                                        action="{{ route('pendamping.layanan.cancel', $serviceRequest) }}"
                                        onsubmit="return confirm('Batalkan permintaan layanan ini?');"
                                    >
                                        @csrf
                                        @method('PATCH')
                                        <x-danger-button class="min-h-[48px] px-5 py-2.5">
                                            Batalkan Permintaan
                                        </x-danger-button>
                                    </form>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif

                @if ($visit->canBeModifiedByCaregiver())
                    <hr class="border-slate-200">

                    <form method="POST" action="{{ route('pendamping.kunjungan.layanan.store', $visit) }}" class="space-y-4">
                        @csrf

                        <h3 class="text-xl font-semibold text-slate-900">
                            Ajukan Permintaan Layanan Baru
                        </h3>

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
                                    <option value="{{ $value }}" @selected(old('type') === $value)>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('type')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="service_notes" value="Catatan Permintaan (Opsional)" class="font-semibold" />
                            <textarea
                                id="service_notes"
                                name="notes"
                                rows="3"
                                class="mt-2 block w-full min-h-[108px] text-lg px-4 py-3 border-2 border-slate-500 rounded-lg shadow-sm text-slate-900 bg-white placeholder:text-slate-500 focus:border-teal-700 focus:ring-2 focus:ring-teal-600"
                                placeholder="Contoh: Mohon pendampingan mulai dari loket pendaftaran."
                            >{{ old('notes') }}</textarea>
                            <x-input-error :messages="$errors->get('notes')" class="mt-2" />
                        </div>

                        <x-primary-button class="w-full sm:w-auto min-h-[52px] px-6 py-3">
                            Ajukan Permintaan Layanan
                        </x-primary-button>
                    </form>
                @endif
            </section>

            <!-- Percakapan & Frasa Cepat -->
            <x-visit-conversation
                :visit="$visit"
                :phrase-templates="$phraseTemplates"
                :action="route('pendamping.kunjungan.pesan.store', $visit)"
                :can-send="$visit->canBeModifiedByCaregiver()"
                title="Percakapan Tertulis"
                empty-text="Belum ada pesan untuk kunjungan ini."
                placeholder="Tulis pesan singkat dan jelas untuk petugas rumah sakit..."
            />
        </div>
    </div>
</x-app-layout>
