<x-app-layout>
    <x-slot name="title">Detail Kunjungan Pasien</x-slot>

    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h1 class="app-heading text-2xl sm:text-3xl font-bold text-slate-900 leading-tight">
                Detail Kunjungan Pasien
            </h1>
            <a
                href="{{ route('petugas.kunjungan.index') }}"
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
                            <span>Lompat ke Percakapan</span>
                        </a>
                    </div>
                </x-alert-banner>
            @endif

            {{-- Navigasi lompat cepat --}}
            <nav aria-label="Lompat cepat di halaman kunjungan" class="flex flex-wrap gap-2">
                <a
                    href="#profil-komunikasi"
                    class="inline-flex items-center gap-2 min-h-[48px] px-4 py-2 rounded-lg bg-white border-2 border-[#115E59] text-base font-semibold text-[#115E59] hover:bg-teal-50 focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2"
                >
                    <span>Profil Komunikasi</span>
                </a>
                <a
                    href="#kelola-antrian"
                    class="inline-flex items-center gap-2 min-h-[48px] px-4 py-2 rounded-lg bg-white border border-slate-300 text-base font-semibold text-slate-900 hover:bg-slate-100 focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2"
                >
                    <span>Antrian &amp; Ruangan</span>
                </a>
                <a
                    href="#permintaan-layanan"
                    class="inline-flex items-center gap-2 min-h-[48px] px-4 py-2 rounded-lg bg-white border border-slate-300 text-base font-semibold text-slate-900 hover:bg-slate-100 focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2"
                >
                    <span>Permintaan Layanan</span>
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

            <!-- 1. Profil Komunikasi Pasien (Paling Atas & Jelas) -->
            <x-communication-profile-card
                id="profil-komunikasi"
                :profile="$visit->patient->communicationProfile"
                :patient-name="$visit->patient->name"
                title="Profil Komunikasi Pasien"
            />

            <!-- 2. Kelola Antrian, Ruangan, Dokter & Pendamping RS -->
            <section id="kelola-antrian" class="bg-white border-2 border-[#115E59] rounded-2xl p-6 space-y-5">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <p class="text-base font-semibold text-[#115E59]">
                            No. Antrian {{ $visit->queue_number ?? '-' }} • Kode {{ $visit->booking_code ?? '-' }}
                        </p>
                        <h2 class="text-xl font-bold text-slate-900">
                            Antrian, Ruangan, Dokter &amp; Pendamping RS
                        </h2>
                    </div>

                    <span class="inline-flex items-center gap-2 self-start px-3.5 py-2 rounded-lg border-2 border-[#115E59] bg-teal-50 text-base font-bold text-[#115E59]">
                        <span>{{ $visit->queueLabel() }}</span>
                    </span>
                </div>

                @can('petugas.visit.manageQueue', $visit)
                    <div class="flex flex-col sm:flex-row flex-wrap gap-3">
                        @if ($visit->queue_status === \App\Models\Visit::QUEUE_MENUNGGU_CHECKIN)
                            <form method="POST" action="{{ route('petugas.kunjungan.queue', $visit) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="queue_status" value="{{ \App\Models\Visit::QUEUE_CHECKIN }}">
                                <button type="submit" class="inline-flex items-center justify-center gap-2 min-h-[48px] px-5 py-2.5 rounded-lg bg-[#115E59] text-white text-base font-semibold hover:bg-[#0F4F4B] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2">
                                    <span>Konfirmasi Check-in Loket</span>
                                </button>
                            </form>
                        @endif

                        @if (in_array($visit->queue_status, [\App\Models\Visit::QUEUE_MENUNGGU_CHECKIN, \App\Models\Visit::QUEUE_CHECKIN], true))
                            <form method="POST" action="{{ route('petugas.kunjungan.queue', $visit) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="queue_status" value="{{ \App\Models\Visit::QUEUE_DIPANGGIL }}">
                                <button type="submit" class="inline-flex items-center justify-center gap-2 min-h-[48px] px-5 py-2.5 rounded-lg bg-[#115E59] text-white text-base font-semibold hover:bg-[#0F4F4B] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2">
                                    <span>Panggil ke Ruangan (Visual)</span>
                                </button>
                            </form>
                        @endif

                        @if ($visit->queue_status === \App\Models\Visit::QUEUE_DIPANGGIL)
                            <form method="POST" action="{{ route('petugas.kunjungan.queue', $visit) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="queue_status" value="{{ \App\Models\Visit::QUEUE_DIPERIKSA }}">
                                <button type="submit" class="inline-flex items-center justify-center gap-2 min-h-[48px] px-5 py-2.5 rounded-lg bg-[#115E59] text-white text-base font-semibold hover:bg-[#0F4F4B] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2">
                                    <span>Mulai Diperiksa Dokter</span>
                                </button>
                            </form>
                        @endif

                        @if ($visit->qr_token)
                            <a
                                href="{{ $visit->ticketUrl() }}"
                                class="inline-flex items-center justify-center gap-2 min-h-[48px] px-4 py-2.5 rounded-lg bg-white border-2 border-slate-700 text-slate-900 text-base font-semibold hover:bg-slate-100 focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2"
                            >
                                <span>Lihat Tiket QR Pasien</span>
                            </a>
                        @endif
                    </div>

                    <form method="POST" action="{{ route('petugas.kunjungan.queue', $visit) }}" class="pt-4 border-t border-[#E2E8F0] space-y-4">
                        @csrf
                        @method('PATCH')

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <x-input-label for="room_name" value="Ruangan Poli" class="font-semibold" />
                                <x-text-input
                                    id="room_name"
                                    name="room_name"
                                    type="text"
                                    class="mt-2 block w-full"
                                    :value="old('room_name', $visit->room_name)"
                                    placeholder="Contoh: Ruang Poli 2 (Lantai 1)"
                                />
                                <x-input-error :messages="$errors->get('room_name')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="doctor_name" value="Dokter yang Menangani" class="font-semibold" />
                                <x-text-input
                                    id="doctor_name"
                                    name="doctor_name"
                                    type="text"
                                    class="mt-2 block w-full"
                                    :value="old('doctor_name', $visit->doctor_name)"
                                    placeholder="Contoh: dr. Rina Kusuma, Sp.PD"
                                />
                                <x-input-error :messages="$errors->get('doctor_name')" class="mt-2" />
                            </div>

                            <div class="sm:col-span-2">
                                <x-input-label for="companion_staff_name" value="Petugas / JBI Pendamping RS" class="font-semibold" />
                                <x-text-input
                                    id="companion_staff_name"
                                    name="companion_staff_name"
                                    type="text"
                                    class="mt-2 block w-full"
                                    :value="old('companion_staff_name', $visit->companion_staff_name)"
                                    placeholder="Contoh: Petugas Rina (JBI)"
                                />
                                <x-input-error :messages="$errors->get('companion_staff_name')" class="mt-2" />
                            </div>
                        </div>

                        <x-primary-button class="min-h-[48px] px-5 py-2.5">
                            Simpan Info Ruangan &amp; Dokter
                        </x-primary-button>
                    </form>
                @endcan
            </section>

            <!-- 3. Identitas Pasien & Jadwal -->
            <section id="ringkasan-kunjungan" class="bg-white border border-[#E2E8F0] rounded-2xl p-5 sm:p-6 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                    <div class="space-y-1">
                        <p class="text-base font-medium text-slate-600">Nama Pasien</p>
                        <h2 class="text-2xl font-bold text-slate-900">{{ $visit->patient->name }}</h2>
                        @if ($visit->patient->birth_date)
                            <p class="text-lg text-slate-700 tabular-nums">
                                Tanggal lahir: {{ $visit->patient->birth_date->format('d-m-Y') }}
                            </p>
                        @endif
                        @if ($visit->patient->caregivers->isNotEmpty())
                            <p class="text-base font-semibold text-[#115E59]">
                                Pendamping keluarga: {{ $visit->patient->caregivers->pluck('name')->implode(', ') }}
                            </p>
                        @endif
                    </div>
                    <x-status-badge :status="$visit->status" :label="$visit->statusLabel()" />
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="bg-[#FAFAF8] border border-[#E2E8F0] rounded-xl p-4 space-y-1">
                        <p class="text-base font-medium text-slate-600">Poli / Layanan</p>
                        <p class="text-lg font-semibold text-slate-900">{{ $visit->department ?: '-' }}</p>
                    </div>
                    <div class="bg-[#FAFAF8] border border-[#E2E8F0] rounded-xl p-4 space-y-1">
                        <p class="text-base font-medium text-slate-600">Jadwal Kunjungan</p>
                        <p class="text-lg font-semibold text-slate-900 tabular-nums">
                            {{ $visit->scheduled_at->format('d-m-Y H:i') }}
                        </p>
                    </div>
                    <div class="bg-[#FAFAF8] border border-[#E2E8F0] rounded-xl p-4 space-y-1">
                        <p class="text-base font-medium text-slate-600">Penjamin</p>
                        <p class="text-lg font-semibold text-slate-900">{{ $visit->guarantor ?: 'Umum / Mandiri' }}</p>
                    </div>
                </div>

                @if ($visit->notes)
                    <div class="bg-[#FAFAF8] border border-[#E2E8F0] rounded-xl p-4 space-y-1">
                        <p class="text-base font-medium text-slate-600">Catatan Kunjungan</p>
                        <p class="text-lg text-slate-900 leading-relaxed whitespace-pre-line">{{ $visit->notes }}</p>
                    </div>
                @endif
            </section>

            <!-- 4. Permintaan Layanan -->
            <section id="permintaan-layanan" class="bg-white border border-[#E2E8F0] rounded-2xl p-6 space-y-5">
                <h2 class="text-xl font-bold text-slate-900">
                    Permintaan Layanan Pendukung
                </h2>

                @if ($visit->serviceRequests->isEmpty())
                    <p class="text-lg text-slate-700 leading-relaxed">
                        Belum ada permintaan layanan untuk kunjungan ini.
                    </p>
                @else
                    <div class="space-y-4">
                        @foreach ($visit->serviceRequests as $serviceRequest)
                            <div class="border-2 border-slate-300 bg-[#FAFAF8] rounded-xl p-4 sm:p-5 space-y-3">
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
                                        <x-primary-button class="w-full sm:w-auto min-h-[52px] px-6 py-3 gap-2">
                                            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                            </svg>
                                            <span>Proses Layanan</span>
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
                                            class="inline-flex items-center justify-center gap-2 w-full sm:w-auto min-h-[52px] px-6 py-3 bg-[#115E59] border border-transparent rounded-lg font-semibold text-base text-white hover:bg-[#0F4F4B] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2 transition-colors duration-150"
                                        >
                                            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                            </svg>
                                            <span>Selesaikan Layanan</span>
                                        </button>
                                    </form>
                                @endcan
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            <!-- 5. Percakapan & Frasa Cepat -->
            <x-visit-conversation
                :visit="$visit"
                :phrase-templates="$phraseTemplates"
                :action="route('petugas.kunjungan.pesan.store', $visit)"
                :can-send="auth()->user()->can('petugas.visit.message', $visit)"
                title="Percakapan Tertulis"
                empty-text="Belum ada pesan. Kirim pesan teks atau pilih frasa cepat di bawah."
                placeholder="Tulis pesan singkat dan jelas untuk pasien atau pendamping..."
            />

            <!-- 6. Tandai Kunjungan Selesai -->
            @can('petugas.visit.complete', $visit)
                <section class="bg-white border-2 border-slate-400 rounded-2xl p-6 space-y-4">
                    <div class="space-y-1">
                        <h2 class="text-xl font-bold text-slate-900">
                            Selesaikan Kunjungan
                        </h2>
                        <p class="text-lg text-slate-700 leading-relaxed">
                            Tekan tombol di bawah hanya jika seluruh pemeriksaan pasien sudah selesai.
                        </p>
                    </div>

                    <x-confirm-action
                        :action="route('petugas.kunjungan.complete', $visit)"
                        method="PATCH"
                        button-text="Tandai Kunjungan Selesai"
                        confirm-title="Tandai Kunjungan Sudah Selesai?"
                        confirm-message="Setelah ditandai selesai, percakapan untuk kunjungan ini akan ditutup."
                        confirm-label="Ya, Tandai Selesai"
                        button-class="w-full sm:w-auto min-h-[52px] px-6 py-3"
                    />
                </section>
            @endcan
        </div>
    </div>
</x-app-layout>
