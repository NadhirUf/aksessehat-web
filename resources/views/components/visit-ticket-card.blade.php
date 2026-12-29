@props([
    'visit',
    'showQr' => true,
])

@php
    $qrSvg = $showQr && $visit->qr_token
        ? \App\Support\QrCodeSvg::render($visit->ticketUrl(), 176, 'QR Tiket ' . $visit->booking_code)
        : null;
    $caregiverNames = $visit->patient?->caregivers?->pluck('name')->filter()->values() ?? collect();
    $facilities = $visit->hospital?->facilities ?? collect();
@endphp

<section aria-labelledby="tiket-antrian-heading-{{ $visit->id }}" class="bg-white border-2 border-[#115E59] rounded-2xl p-6 space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-3 border-b border-[#E2E8F0]">
        <div>
            <p class="text-base font-semibold text-[#115E59]">Tiket Pendaftaran &amp; Antrian QR</p>
            <h2 id="tiket-antrian-heading-{{ $visit->id }}" class="text-xl font-bold text-slate-900">
                No. Antrian: {{ $visit->queue_number ?? '-' }} ({{ $visit->booking_code ?? '-' }})
            </h2>
        </div>

        <span class="inline-flex items-center gap-2 self-start px-3.5 py-2 rounded-lg border-2 border-[#115E59] bg-teal-50 text-base font-bold text-[#115E59]">
            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <circle cx="12" cy="12" r="9" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2" />
            </svg>
            <span>{{ $visit->queueLabel() }}</span>
        </span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-center">
        @if ($qrSvg)
            <div class="md:col-span-5 flex flex-col items-center text-center space-y-2 p-4 rounded-xl bg-[#FAFAF8] border border-[#E2E8F0]">
                <div class="p-2 bg-white border border-slate-300 rounded-lg">
                    {!! $qrSvg !!}
                </div>
                <p class="text-lg font-bold tracking-wider text-slate-900 tabular-nums">
                    {{ $visit->booking_code }}
                </p>
                <p class="text-base text-slate-700">
                    Scan dengan Google Scan / Kamera HP saat tiba di loket
                </p>
            </div>
        @endif

        <div class="{{ $qrSvg ? 'md:col-span-7' : 'md:col-span-12' }} space-y-3">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div class="p-3.5 rounded-xl bg-[#FAFAF8] border border-[#E2E8F0]">
                    <p class="text-base font-medium text-slate-600">Estimasi Kehadiran</p>
                    <p class="text-lg font-bold text-slate-900 tabular-nums">{{ $visit->estimatedWindowLabel() }}</p>
                </div>
                <div class="p-3.5 rounded-xl bg-[#FAFAF8] border border-[#E2E8F0]">
                    <p class="text-base font-medium text-slate-600">Penjamin</p>
                    <p class="text-lg font-bold text-slate-900">{{ $visit->guarantor ?: 'Umum / Mandiri' }}</p>
                </div>
                <div class="p-3.5 rounded-xl bg-[#FAFAF8] border border-[#E2E8F0]">
                    <p class="text-base font-medium text-slate-600">Dokter Tujuan</p>
                    <p class="text-lg font-bold text-slate-900">{{ $visit->doctor_name ?: 'Dokter Jaga Poli' }}</p>
                </div>
                <div class="p-3.5 rounded-xl bg-[#FAFAF8] border border-[#E2E8F0]">
                    <p class="text-base font-medium text-slate-600">Ruangan Tujuan</p>
                    <p class="text-lg font-bold text-[#115E59]">{{ $visit->room_name ?: ($visit->department ?: 'Loket Poli') }}</p>
                </div>
            </div>

            <div class="p-3.5 rounded-xl bg-[#FAFAF8] border border-[#E2E8F0] space-y-1">
                <p class="text-base font-medium text-slate-600">Pendamping</p>
                <p class="text-base font-bold text-slate-900">
                    @if ($caregiverNames->isNotEmpty())
                        Keluarga: {{ $caregiverNames->implode(', ') }}
                    @else
                        Mandiri
                    @endif
                    @if ($visit->companion_staff_name)
                        • Petugas/JBI RS: {{ $visit->companion_staff_name }}
                    @endif
                </p>
            </div>

            @if ($visit->qr_token)
                <div class="flex flex-col sm:flex-row flex-wrap gap-3 pt-1">
                    <a
                        href="{{ $visit->ticketUrl() }}"
                        class="inline-flex items-center justify-center gap-2 min-h-[48px] px-4 py-2.5 rounded-lg bg-[#115E59] text-white text-base font-semibold hover:bg-[#0F4F4B] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2"
                    >
                        <span>Buka Halaman Tiket QR</span>
                    </a>
                    <a
                        href="{{ $visit->roomGuideUrl() }}"
                        class="inline-flex items-center justify-center gap-2 min-h-[48px] px-4 py-2.5 rounded-lg bg-white border-2 border-[#115E59] text-[#115E59] text-base font-semibold hover:bg-teal-50 focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2"
                    >
                        <span>Panduan Menemui Dokter &amp; Ruangan</span>
                    </a>
                    <a
                        href="{{ route('queue.board', $visit->hospital) }}"
                        class="inline-flex items-center justify-center gap-2 min-h-[48px] px-4 py-2.5 rounded-lg bg-white border-2 border-slate-700 text-slate-900 text-base font-semibold hover:bg-slate-100 focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2"
                    >
                        <span>Layar Antrean RS</span>
                    </a>
                </div>
            @endif
        </div>
    </div>

    @if ($facilities->isNotEmpty())
        <div class="pt-4 border-t border-[#E2E8F0] space-y-2">
            <p class="text-base font-bold text-slate-900">Fasilitas Aksesibilitas {{ $visit->hospital->name }}:</p>
            <div class="flex flex-wrap gap-2">
                @foreach ($facilities as $facility)
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border text-base font-semibold {{ $facility->is_available ? 'bg-teal-50 border-[#115E59] text-[#115E59]' : 'bg-slate-100 border-slate-300 text-slate-600' }}">
                        @if ($facility->is_available)
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                        @else
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        @endif
                        <span>{{ $facility->name }}</span>
                    </span>
                @endforeach
            </div>
        </div>
    @endif
</section>
