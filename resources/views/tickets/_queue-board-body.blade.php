<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <div>
        <p class="text-base font-semibold text-[#115E59]">Layar Antrean Visual (Tanpa Suara)</p>
        <h1 class="ticket-heading text-2xl sm:text-3xl font-bold text-slate-900">
            {{ $hospital->name }} ({{ $hospital->city }})
        </h1>
    </div>

    <a
        href="{{ route('queue.board', $hospital) }}"
        class="inline-flex items-center justify-center gap-2 min-h-[48px] px-5 py-2.5 rounded-xl bg-white border-2 border-[#115E59] text-[#115E59] text-base font-semibold hover:bg-teal-50 focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2"
    >
        <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
        </svg>
        <span>Muat Ulang Layar</span>
    </a>
</div>

{{-- Panggilan aktif saat ini --}}
<section aria-labelledby="panggilan-aktif-heading" class="bg-teal-50 border-4 border-[#115E59] rounded-2xl p-6 space-y-4">
    <div class="flex items-center gap-3">
        <svg class="w-7 h-7 text-[#115E59] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
        </svg>
        <h2 id="panggilan-aktif-heading" class="ticket-heading text-xl font-bold text-[#115E59]">
            Sedang Dipanggil ke Ruangan
        </h2>
    </div>

    @if ($calledVisits->isEmpty())
        <p class="text-lg text-slate-800">
            Belum ada nomor antrian yang sedang dipanggil saat ini.
        </p>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            @foreach ($calledVisits as $called)
                <div class="bg-white border-2 border-[#115E59] rounded-xl p-5 space-y-2">
                    <p class="text-3xl font-bold text-[#115E59] tabular-nums">
                        No. {{ $called->queue_number ?? '-' }} ({{ $called->booking_code }})
                    </p>
                    <p class="text-lg font-bold text-slate-900">
                        Menuju: {{ $called->room_name ?: ($called->department ?: 'Ruang Poli') }}
                    </p>
                    <p class="text-base text-slate-800">
                        Dokter: {{ $called->doctor_name ?: 'Dokter Jaga' }}
                    </p>
                </div>
            @endforeach
        </div>
    @endif
</section>

{{-- Daftar Antrian Terjadwal --}}
<section aria-labelledby="daftar-antrian-heading" class="bg-white border border-[#E2E8F0] rounded-2xl p-6 space-y-4">
    <h2 id="daftar-antrian-heading" class="ticket-heading text-xl font-bold text-slate-900">
        Daftar Antrian Terjadwal
    </h2>

    @if ($visits->isEmpty())
        <p class="text-lg text-slate-700">Belum ada antrian terjadwal untuk rumah sakit ini.</p>
    @else
        <div class="space-y-3">
            @foreach ($visits as $visit)
                <div class="p-4 rounded-xl border {{ $visit->queue_status === \App\Models\Visit::QUEUE_DIPANGGIL ? 'border-2 border-[#115E59] bg-teal-50' : 'border-slate-300 bg-[#FAFAF8]' }} flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div class="space-y-1">
                        <p class="text-lg font-bold text-slate-900 tabular-nums">
                            No. {{ $visit->queue_number ?? '-' }} • {{ $visit->booking_code }} — {{ $visit->department }}
                        </p>
                        <p class="text-base text-slate-800">
                            {{ $visit->room_name ?: 'Ruang Poli' }} • {{ $visit->doctor_name ?: 'Dokter Poli' }}
                        </p>
                    </div>
                    <span class="inline-flex items-center gap-2 self-start px-3.5 py-1.5 rounded-lg border-2 border-[#115E59] bg-white text-base font-bold text-[#115E59]">
                        <span>{{ $visit->queueLabel() }}</span>
                    </span>
                </div>
            @endforeach
        </div>
    @endif
</section>
