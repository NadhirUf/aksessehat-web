@if (session('status'))
    <x-alert-banner type="status" :message="session('status')" />
@endif

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <h1 class="ticket-heading text-2xl sm:text-3xl font-bold text-slate-900">
        Detail Pendaftaran
    </h1>
    <a
        href="{{ $visit->roomGuideUrl() }}"
        class="inline-flex items-center justify-center gap-2 min-h-[48px] px-5 py-2.5 rounded-xl bg-[#115E59] text-white text-base font-semibold hover:bg-[#0F4F4B] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2"
    >
        <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
        </svg>
        <span>Panduan Ruangan &amp; Dokter</span>
    </a>
</div>

{{-- Banner panggilan visual tanpa suara --}}
@if ($visit->queue_status === \App\Models\Visit::QUEUE_DIPANGGIL)
    <section role="status" class="bg-teal-50 border-4 border-[#115E59] rounded-2xl p-5 sm:p-6 space-y-3">
        <div class="flex items-start gap-3">
            <svg class="w-7 h-7 text-[#115E59] shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
            </svg>
            <div class="space-y-1">
                <p class="text-xl font-bold text-[#115E59]">
                    Giliran Anda Dipanggil ke Ruangan!
                </p>
                <p class="text-lg text-slate-900 leading-relaxed">
                    Silakan menuju <strong>{{ $visit->room_name ?: ($visit->department ?: 'Ruang Poli') }}</strong> untuk menemui <strong>{{ $visit->doctor_name ?: 'Dokter Poli' }}</strong>.
                </p>
            </div>
        </div>
        <a
            href="{{ $visit->roomGuideUrl() }}"
            class="inline-flex items-center justify-center gap-2 min-h-[48px] px-5 py-2.5 rounded-lg bg-[#115E59] text-white text-base font-semibold hover:bg-[#0F4F4B] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2"
        >
            <span>Lihat Panduan Lengkap ke Ruangan</span>
        </a>
    </section>
@endif

{{-- Kartu QR Code + Nomor Antrian + Estimasi (terinspirasi contoh tiket RS) --}}
<section class="bg-white border border-[#E2E8F0] rounded-2xl p-6 sm:p-8 text-center space-y-4">
    <div class="inline-flex justify-center p-3 bg-white border-2 border-[#E2E8F0] rounded-xl">
        {!! $qrSvg !!}
    </div>

    <div class="space-y-1">
        <p class="text-2xl sm:text-3xl font-bold tracking-wider text-slate-900 tabular-nums">
            {{ $visit->booking_code }}
        </p>
        <p class="text-xl font-bold text-[#115E59] tabular-nums">
            No. Antrian: {{ $visit->queue_number ?? '-' }}
        </p>
    </div>

    <div class="pt-4 border-t border-[#E2E8F0] space-y-1">
        <p class="text-base font-medium text-slate-600">Estimasi Kehadiran</p>
        <p class="text-xl font-bold text-slate-900 tabular-nums">
            {{ $visit->estimatedWindowLabel() }}
        </p>
        <p class="text-base font-semibold text-[#115E59]">
            Status Antrian: {{ $visit->queueLabel() }}
        </p>
    </div>
</section>

{{-- Panel Aksi Cepat jika di-scan oleh Petugas RS yang sedang login --}}
@if ($isPetugasSameHospital)
    <section aria-labelledby="petugas-scan-aksi" class="bg-teal-50 border-2 border-[#115E59] rounded-2xl p-6 space-y-4">
        <div class="space-y-1">
            <h2 id="petugas-scan-aksi" class="ticket-heading text-xl font-bold text-slate-900">
                Aksi Cepat Petugas RS (Hasil Scan QR)
            </h2>
            <p class="text-base text-slate-800">
                Anda masuk sebagai Petugas {{ $visit->hospital->name }}. Perbarui posisi antrian pasien langsung dari sini.
            </p>
        </div>

        <div class="flex flex-col sm:flex-row flex-wrap gap-3">
            @if ($visit->queue_status === \App\Models\Visit::QUEUE_MENUNGGU_CHECKIN)
                <form method="POST" action="{{ route('petugas.kunjungan.queue', $visit) }}">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="queue_status" value="{{ \App\Models\Visit::QUEUE_CHECKIN }}">
                    <button type="submit" class="inline-flex items-center justify-center gap-2 min-h-[48px] px-5 py-3 rounded-lg bg-[#115E59] text-white text-base font-semibold hover:bg-[#0F4F4B] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2">
                        <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>
                        <span>Konfirmasi Check-in Loket</span>
                    </button>
                </form>
            @endif

            @if (in_array($visit->queue_status, [\App\Models\Visit::QUEUE_MENUNGGU_CHECKIN, \App\Models\Visit::QUEUE_CHECKIN], true) && $visit->status === \App\Models\Visit::STATUS_TERJADWAL)
                <form method="POST" action="{{ route('petugas.kunjungan.queue', $visit) }}">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="queue_status" value="{{ \App\Models\Visit::QUEUE_DIPANGGIL }}">
                    <button type="submit" class="inline-flex items-center justify-center gap-2 min-h-[48px] px-5 py-3 rounded-lg bg-[#115E59] text-white text-base font-semibold hover:bg-[#0F4F4B] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2">
                        <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                        </svg>
                        <span>Panggil ke Ruangan</span>
                    </button>
                </form>
            @endif

            @if ($visit->queue_status === \App\Models\Visit::QUEUE_DIPANGGIL && $visit->status === \App\Models\Visit::STATUS_TERJADWAL)
                <form method="POST" action="{{ route('petugas.kunjungan.queue', $visit) }}">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="queue_status" value="{{ \App\Models\Visit::QUEUE_DIPERIKSA }}">
                    <button type="submit" class="inline-flex items-center justify-center gap-2 min-h-[48px] px-5 py-3 rounded-lg bg-[#115E59] text-white text-base font-semibold hover:bg-[#0F4F4B] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2">
                        <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Mulai Diperiksa Dokter</span>
                    </button>
                </form>
            @endif

            <a
                href="{{ route('petugas.kunjungan.show', $visit) }}"
                class="inline-flex items-center justify-center gap-2 min-h-[48px] px-5 py-3 rounded-lg bg-white border-2 border-[#115E59] text-[#115E59] text-base font-semibold hover:bg-teal-100 focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2"
            >
                <span>Buka Profil Komunikasi &amp; Layanan</span>
            </a>
        </div>
    </section>
@endif

{{-- Kartu Detail Pasien, Poli, Dokter, Ruangan, Pendamping, Penjamin --}}
<section class="bg-white border border-[#E2E8F0] rounded-2xl p-6 space-y-4">
    <h2 class="ticket-heading text-xl font-bold text-slate-900">
        Informasi Kunjungan
    </h2>

    <dl class="divide-y divide-[#E2E8F0]">
        <div class="py-3 space-y-1">
            <dt class="text-base font-medium text-slate-600">Nama Pasien</dt>
            <dd class="text-lg font-bold text-slate-900">{{ $displayPatientName }}</dd>
        </div>
        <div class="py-3 space-y-1">
            <dt class="text-base font-medium text-slate-600">Untuk Tanggal</dt>
            <dd class="text-lg font-bold text-slate-900 tabular-nums">{{ $visit->scheduled_at->format('d/m/Y H:i') }}</dd>
        </div>
        <div class="py-3 space-y-1">
            <dt class="text-base font-medium text-slate-600">Rumah Sakit</dt>
            <dd class="text-lg font-bold text-slate-900">{{ $visit->hospital->name }} ({{ $visit->hospital->city }})</dd>
        </div>
        <div class="py-3 space-y-1">
            <dt class="text-base font-medium text-slate-600">Poli Tujuan</dt>
            <dd class="text-lg font-bold text-slate-900">{{ $visit->department ?: '-' }}</dd>
        </div>
        <div class="py-3 space-y-1">
            <dt class="text-base font-medium text-slate-600">Ruangan Tujuan</dt>
            <dd class="text-lg font-bold text-[#115E59]">{{ $visit->room_name ?: 'Akan diinformasikan petugas saat check-in' }}</dd>
        </div>
        <div class="py-3 space-y-1">
            <dt class="text-base font-medium text-slate-600">Dokter</dt>
            <dd class="text-lg font-bold text-slate-900">{{ $visit->doctor_name ?: 'Dokter Jaga Poli' }}</dd>
        </div>
        <div class="py-3 space-y-1">
            <dt class="text-base font-medium text-slate-600">Pendamping</dt>
            <dd class="text-lg font-bold text-slate-900">
                @if ($canSeeFullIdentity && $caregiverNames->isNotEmpty())
                    Keluarga: {{ $caregiverNames->implode(', ') }}
                @elseif ($caregiverNames->isNotEmpty())
                    Pendamping keluarga terdaftar
                @else
                    Mandiri / Belum ada pendamping keluarga
                @endif
                @if ($visit->companion_staff_name)
                    <span class="block text-base font-semibold text-[#115E59] mt-1">
                        Petugas / JBI RS: {{ $visit->companion_staff_name }}
                    </span>
                @endif
            </dd>
        </div>
        <div class="py-3 space-y-1">
            <dt class="text-base font-medium text-slate-600">Penjamin</dt>
            <dd class="text-lg font-bold text-slate-900">{{ $visit->guarantor ?: 'Umum / Mandiri' }}</dd>
        </div>
    </dl>
</section>

{{-- Stepper visual tahapan antrian --}}
<section aria-labelledby="tahapan-antrian-heading" class="bg-white border border-[#E2E8F0] rounded-2xl p-6 space-y-4">
    <h2 id="tahapan-antrian-heading" class="ticket-heading text-xl font-bold text-slate-900">
        Tahapan Antrian di Rumah Sakit
    </h2>

    @if ($visit->queue_status === \App\Models\Visit::QUEUE_DIBATALKAN)
        <p class="px-4 py-3 rounded-xl bg-rose-50 border-2 border-rose-800 text-base font-bold text-rose-950">
            Kunjungan ini telah dibatalkan.
        </p>
    @else
        <ol class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            @foreach ($queueSteps as $step)
                @php
                    $isActive = $currentOrder === $step['order'];
                    $isDone = $currentOrder > $step['order'];
                @endphp
                <li class="rounded-xl border-2 p-3.5 space-y-1.5 {{ $isActive ? 'border-[#115E59] bg-teal-50' : ($isDone ? 'border-[#115E59] bg-white' : 'border-slate-300 bg-[#FAFAF8]') }}">
                    <div class="flex items-center gap-2">
                        @if ($isActive || $isDone)
                            <svg class="w-5 h-5 text-[#115E59] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                        @else
                            <svg class="w-5 h-5 text-slate-500 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <circle cx="12" cy="12" r="9" />
                            </svg>
                        @endif
                        <span class="text-base font-bold text-slate-900">{{ $step['order'] }}. {{ $step['label'] }}</span>
                    </div>
                    <p class="text-base font-semibold {{ $isActive ? 'text-[#115E59]' : 'text-slate-700' }}">
                        {{ $isActive ? 'Langkah saat ini' : ($isDone ? 'Selesai' : 'Menunggu') }}
                    </p>
                </li>
            @endforeach
        </ol>
    @endif
</section>

{{-- Aksi lanjutan --}}
<div class="flex flex-col sm:flex-row flex-wrap gap-3">
    <a
        href="{{ $visit->roomGuideUrl() }}"
        class="inline-flex items-center justify-center gap-2 min-h-[52px] px-6 py-3 rounded-xl bg-[#115E59] text-white text-base font-semibold hover:bg-[#0F4F4B] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2"
    >
        <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
        </svg>
        <span>Buka Halaman Panduan Menuju Dokter</span>
    </a>

    <a
        href="{{ route('queue.board', $visit->hospital) }}"
        class="inline-flex items-center justify-center gap-2 min-h-[52px] px-6 py-3 rounded-xl bg-white border-2 border-slate-700 text-slate-900 text-base font-semibold hover:bg-slate-100 focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2"
    >
        <span>Lihat Layar Antrean Visual RS</span>
    </a>

    @if ($detailUrl)
        <a
            href="{{ $detailUrl }}"
            class="inline-flex items-center justify-center gap-2 min-h-[52px] px-6 py-3 rounded-xl bg-white border-2 border-[#115E59] text-[#115E59] text-base font-semibold hover:bg-teal-50 focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2"
        >
            <span>Buka Chat &amp; Detail Kunjungan</span>
        </a>
    @elseif (! Auth::check())
        <a
            href="{{ route('login') }}"
            class="inline-flex items-center justify-center gap-2 min-h-[52px] px-6 py-3 rounded-xl bg-white border-2 border-[#115E59] text-[#115E59] text-base font-semibold hover:bg-teal-50 focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2"
        >
            <span>Masuk untuk Chat &amp; Profil Komunikasi</span>
        </a>
    @endif
</div>
