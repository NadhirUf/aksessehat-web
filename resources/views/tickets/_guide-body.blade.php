<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <h1 class="ticket-heading text-2xl sm:text-3xl font-bold text-slate-900">
        Panduan Menuju Dokter &amp; Ruangan
    </h1>
    <a
        href="{{ $visit->ticketUrl() }}"
        class="inline-flex items-center justify-center gap-2 min-h-[48px] px-5 py-2.5 rounded-xl bg-white border-2 border-slate-700 text-slate-900 text-base font-semibold hover:bg-slate-100 focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2"
    >
        <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
        </svg>
        <span>Kembali ke Tiket QR</span>
    </a>
</div>

{{-- Kartu arah utama (DeafSpace visual wayfinding) --}}
<section class="bg-teal-50 border-4 border-[#115E59] rounded-2xl p-6 sm:p-8 space-y-5">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <span class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#115E59] text-white text-base font-bold tabular-nums">
            <span>No. Antrian {{ $visit->queue_number ?? '-' }}</span>
            <span>•</span>
            <span>{{ $visit->booking_code }}</span>
        </span>
        <span class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg bg-white border-2 border-[#115E59] text-base font-bold text-[#115E59]">
            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <circle cx="12" cy="12" r="9" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2" />
            </svg>
            <span>{{ $visit->queueLabel() }}</span>
        </span>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="bg-white border-2 border-[#115E59] rounded-xl p-5 space-y-1.5">
            <p class="text-base font-semibold text-[#115E59]">Ruangan yang Dituju</p>
            <p class="text-2xl font-bold text-slate-900 leading-snug">
                {{ $visit->room_name ?: ($visit->department ?: 'Loket Pendaftaran Poli') }}
            </p>
            <p class="text-base text-slate-700">
                Poli: {{ $visit->department ?: '-' }} • {{ $visit->hospital->name }}
            </p>
        </div>

        <div class="bg-white border-2 border-[#115E59] rounded-xl p-5 space-y-1.5">
            <p class="text-base font-semibold text-[#115E59]">Dokter yang Ditemui</p>
            <p class="text-2xl font-bold text-slate-900 leading-snug">
                {{ $visit->doctor_name ?: 'Dokter Jaga Poli' }}
            </p>
            <p class="text-base text-slate-700 tabular-nums">
                Jadwal: {{ $visit->scheduled_at->format('d/m/Y H:i') }} (Estimasi {{ $visit->estimatedWindowLabel() }})
            </p>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="bg-white border border-slate-300 rounded-xl p-5 space-y-1.5">
            <p class="text-base font-semibold text-slate-700">Bersama Pendamping</p>
            <p class="text-lg font-bold text-slate-900 leading-relaxed">
                @if ($canSeeFullIdentity && $caregiverNames->isNotEmpty())
                    Pendamping Keluarga: {{ $caregiverNames->implode(', ') }}
                @elseif ($caregiverNames->isNotEmpty())
                    Didampingi pendamping keluarga terdaftar
                @else
                    Pasien hadir mandiri
                @endif
            </p>
            @if ($visit->companion_staff_name)
                <p class="text-base font-bold text-[#115E59]">
                    Pendamping / Juru Bahasa RS: {{ $visit->companion_staff_name }}
                </p>
            @endif
        </div>

        <div class="bg-white border border-slate-300 rounded-xl p-5 space-y-1.5">
            <p class="text-base font-semibold text-slate-700">Pasien &amp; Penjamin</p>
            <p class="text-lg font-bold text-slate-900">
                {{ $displayPatientName }}
            </p>
            <p class="text-base text-slate-800">
                Penjamin: <strong>{{ $visit->guarantor ?: 'Umum / Mandiri' }}</strong>
            </p>
        </div>
    </div>
</section>

{{-- Kartu siap-tunjuk ke satpam/resepsionis (tanpa perlu bicara lisan) --}}
<section class="bg-white border-2 border-slate-800 rounded-2xl p-6 space-y-4">
    <div class="flex items-center gap-3">
        <svg class="w-6 h-6 text-[#115E59] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M7 8h10M7 12h6m-2 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" />
        </svg>
        <h2 class="ticket-heading text-xl font-bold text-slate-900">
            Tunjukkan Layar Ini ke Petugas / Satpam RS
        </h2>
    </div>

    <div class="bg-[#FAFAF8] border border-slate-300 rounded-xl p-5 space-y-2 text-lg text-slate-900 leading-relaxed">
        <p class="font-bold">
            &ldquo;Halo, saya pasien disabilitas pendengaran/wicara (No. Antrian {{ $visit->queue_number ?? '-' }}, Kode {{ $visit->booking_code }}).&rdquo;
        </p>
        <p>
            Saya hendak menuju <strong>{{ $visit->room_name ?: ($visit->department ?: 'poli tujuan') }}</strong> untuk menemui <strong>{{ $visit->doctor_name ?: 'dokter poli' }}</strong>.
            Mohon arahkan saya secara tertulis atau tunjukkan arahnya.
        </p>
        @if ($profile)
            <p class="font-semibold text-[#115E59] pt-1">
                Kebutuhan komunikasi: {{ $methods->isNotEmpty() ? $methods->implode(', ') : 'Komunikasi tertulis' }}
                @if ($profile->needs_interpreter) • Membutuhkan Juru Bahasa Isyarat @endif
                @if ($profile->needs_companion) • Membutuhkan Pendamping @endif
            </p>
        @endif
    </div>
</section>

{{-- Status layanan pendukung & fasilitas RS --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <section class="bg-white border border-[#E2E8F0] rounded-2xl p-6 space-y-3">
        <h2 class="ticket-heading text-lg font-bold text-slate-900">
            Layanan Pendukung Diminta
        </h2>
        @if ($visit->serviceRequests->isEmpty())
            <p class="text-base text-slate-700">Belum ada permintaan layanan tambahan.</p>
        @else
            <ul class="space-y-2.5">
                @foreach ($visit->serviceRequests as $sr)
                    <li class="p-3 rounded-xl bg-[#FAFAF8] border border-slate-300 space-y-1">
                        <p class="text-base font-bold text-slate-900">{{ $sr->typeLabel() }}</p>
                        <p class="text-base font-semibold text-[#115E59]">Status: {{ $sr->statusLabel() }}</p>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>

    <section class="bg-white border border-[#E2E8F0] rounded-2xl p-6 space-y-3">
        <h2 class="ticket-heading text-lg font-bold text-slate-900">
            Fasilitas Aksesibilitas {{ $visit->hospital->name }}
        </h2>
        @if ($facilities->isEmpty())
            <p class="text-base text-slate-700">Informasi fasilitas belum tercatat.</p>
        @else
            <ul class="space-y-2">
                @foreach ($facilities as $facility)
                    <li class="flex items-center gap-2.5 text-base {{ $facility->is_available ? 'text-slate-900 font-semibold' : 'text-slate-600' }}">
                        @if ($facility->is_available)
                            <svg class="w-5 h-5 text-[#115E59] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>{{ $facility->name }}: Tersedia</span>
                        @else
                            <svg class="w-5 h-5 text-slate-500 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                            <span>{{ $facility->name }}: Belum tersedia</span>
                        @endif
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
</div>

@if ($detailUrl)
    <div>
        <a
            href="{{ $detailUrl }}"
            class="inline-flex items-center justify-center gap-2 min-h-[52px] px-6 py-3 rounded-xl bg-[#115E59] text-white text-base font-semibold hover:bg-[#0F4F4B] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2"
        >
            <span>Buka Chat &amp; Pilih Rasa Sakit di Detail Kunjungan</span>
        </a>
    </div>
@endif
