@props([
    'visit',
    'action',
    'canSend' => false,
    'title' => 'Pemilih Rasa Sakit & Keluhan Visual',
    'profile' => null,
    'patientName' => null,
])

@php
    $bodyAreas = [
        [
            'label' => 'Kepala / Pusing',
            'icon' => 'M12 14a5 5 0 100-10 5 5 0 000 10zm-7 7a7 7 0 0114 0',
        ],
        [
            'label' => 'Telinga / Tenggorokan',
            'icon' => 'M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4',
        ],
        [
            'label' => 'Dada / Sesak Napas',
            'icon' => 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z',
        ],
        [
            'label' => 'Perut / Mual',
            'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
        ],
        [
            'label' => 'Punggung / Leher',
            'icon' => 'M12 3v18m-4-6l4 4 4-4',
        ],
        [
            'label' => 'Tangan / Kaki',
            'icon' => 'M7 11.5V14m0-2.5v-6a1.5 1.5 0 113 0m-3 6a1.5 1.5 0 00-3 0v2a7.5 7.5 0 0015 0v-5a1.5 1.5 0 00-3 0m-6-3V11m0-5.5v-1a1.5 1.5 0 013 0v1m0 0V11',
        ],
        [
            'label' => 'Demam / Lemas',
            'icon' => 'M13 10V3L4 14h7v7l9-11h-7z',
        ],
        [
            'label' => 'Kulit / Gatal',
            'icon' => 'M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
        ],
    ];

    $painLevels = [
        [
            'value' => 'Ringan (masih bisa ditahan)',
            'short' => 'Ringan',
            'desc' => 'Masih bisa ditahan',
            'icon' => 'M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
        ],
        [
            'value' => 'Sedang (cukup mengganggu)',
            'short' => 'Sedang',
            'desc' => 'Cukup mengganggu',
            'icon' => 'M8 15h8M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
        ],
        [
            'value' => 'Berat (sakit sekali, butuh segera dibantu)',
            'short' => 'Berat',
            'desc' => 'Butuh segera dibantu',
            'icon' => 'M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
        ],
    ];

    $methods = collect($profile?->preferred_methods ?? [])
        ->map(fn ($item) => \App\Models\CommunicationProfile::PREFERRED_METHODS[$item] ?? $item);
@endphp

<section
    id="pemilih-keluhan"
    aria-labelledby="pain-selector-heading"
    x-data="{
        selectedArea: 'Kepala / Pusing',
        selectedLevel: 'Sedang (cukup mengganggu)',
        extraNote: '',
        doctorViewOpen: false,
        composedMessage() {
            let msg = '[Keluhan Visual] Bagian sakit: ' + this.selectedArea + ' | Tingkat nyeri: ' + this.selectedLevel + '.';
            if (this.extraNote.trim() !== '') {
                msg += ' Catatan: ' + this.extraNote.trim();
            }
            return msg;
        }
    }"
    @keydown.escape.window="doctorViewOpen = false"
    class="bg-white border-2 border-[#115E59] rounded-2xl p-6 space-y-6"
>
    <div class="space-y-1.5">
        <div class="flex items-center gap-3">
            <span class="inline-flex items-center justify-center w-11 h-11 rounded-xl bg-teal-50 border-2 border-[#115E59] text-[#115E59] shrink-0">
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </span>
            <h2 id="pain-selector-heading" class="text-xl font-bold text-slate-900">
                {{ $title }}
            </h2>
        </div>
        <p class="text-base text-slate-800 leading-relaxed">
            Ketuk bagian tubuh yang terasa sakit dan tingkat nyerinya, lalu kirim ke chat atau tunjukkan layar besar langsung ke dokter tanpa harus berbicara.
        </p>
    </div>

    {{-- Langkah 1: Bagian Tubuh --}}
    <div class="space-y-3">
        <p class="text-lg font-bold text-slate-900">
            1. Pilih bagian yang terasa sakit:
        </p>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3" role="radiogroup" aria-label="Pilih bagian yang sakit">
            @foreach ($bodyAreas as $area)
                <button
                    type="button"
                    role="radio"
                    :aria-checked="(selectedArea === @js($area['label'])).toString()"
                    @click="selectedArea = @js($area['label'])"
                    :class="selectedArea === @js($area['label'])
                        ? 'bg-[#115E59] text-white border-[#115E59]'
                        : 'bg-[#FAFAF8] text-slate-900 border-slate-300 hover:bg-teal-50'"
                    class="flex items-center gap-3 min-h-[56px] p-3.5 rounded-xl border-2 text-left text-base font-bold focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2 transition-colors duration-150"
                >
                    <svg class="w-6 h-6 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $area['icon'] }}" />
                    </svg>
                    <span>{{ $area['label'] }}</span>
                </button>
            @endforeach
        </div>
    </div>

    {{-- Langkah 2: Tingkat Nyeri --}}
    <div class="space-y-3">
        <p class="text-lg font-bold text-slate-900">
            2. Pilih tingkat rasa sakit:
        </p>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3" role="radiogroup" aria-label="Pilih tingkat rasa sakit">
            @foreach ($painLevels as $level)
                <button
                    type="button"
                    role="radio"
                    :aria-checked="(selectedLevel === @js($level['value'])).toString()"
                    @click="selectedLevel = @js($level['value'])"
                    :class="selectedLevel === @js($level['value'])
                        ? 'bg-[#115E59] text-white border-[#115E59]'
                        : 'bg-[#FAFAF8] text-slate-900 border-slate-300 hover:bg-teal-50'"
                    class="flex items-start gap-3 min-h-[56px] p-4 rounded-xl border-2 text-left focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2 transition-colors duration-150"
                >
                    <svg class="w-6 h-6 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $level['icon'] }}" />
                    </svg>
                    <div>
                        <p class="text-base font-bold">{{ $level['short'] }}</p>
                        <p class="text-base opacity-90">{{ $level['desc'] }}</p>
                    </div>
                </button>
            @endforeach
        </div>
    </div>

    {{-- Catatan opsional --}}
    <div>
        <label for="pain-extra-note-{{ $visit->id }}" class="block text-base font-bold text-slate-900">
            3. Keterangan tambahan (opsional)
        </label>
        <input
            id="pain-extra-note-{{ $visit->id }}"
            type="text"
            x-model="extraNote"
            maxlength="200"
            placeholder="Contoh: Sudah 2 hari, sakit saat menelan."
            class="mt-2 block w-full min-h-[48px] text-lg px-4 py-2.5 border-2 border-slate-500 rounded-lg text-slate-900 bg-white placeholder:text-slate-500 focus:border-[#115E59] focus:ring-2 focus:ring-[#115E59]"
        >
    </div>

    {{-- Ringkasan & Tombol Aksi --}}
    <div class="bg-teal-50 border border-[#115E59] rounded-xl p-4 space-y-4">
        <div class="space-y-1">
            <p class="text-base font-semibold text-[#115E59]">Ringkasan keluhan siap kirim / tunjuk:</p>
            <p class="text-lg font-bold text-slate-900 leading-relaxed" x-text="composedMessage()"></p>
        </div>

        <div class="flex flex-col sm:flex-row flex-wrap gap-3">
            <button
                type="button"
                @click="doctorViewOpen = true; $nextTick(() => $refs.closeDoctorViewBtn?.focus())"
                class="inline-flex items-center justify-center gap-2 min-h-[52px] px-5 py-3 rounded-lg bg-white border-2 border-[#115E59] text-[#115E59] text-base font-bold hover:bg-teal-100 focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2"
            >
                <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5v-4m0 4h-4m4 0l-5-5" />
                </svg>
                <span>Tunjukkan Keluhan ke Dokter (Layar Besar)</span>
            </button>

            @if ($canSend)
                <form method="POST" action="{{ $action }}">
                    @csrf
                    <input type="hidden" name="body" :value="composedMessage()" value="[Keluhan Visual] Bagian sakit: Kepala / Pusing | Tingkat nyeri: Sedang (cukup mengganggu).">
                    <button
                        type="submit"
                        class="inline-flex items-center justify-center gap-2 w-full sm:w-auto min-h-[52px] px-6 py-3 rounded-lg bg-[#115E59] text-white text-base font-bold hover:bg-[#0F4F4B] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2"
                    >
                        <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M22 2L11 13M22 2l-7 20-4-9-9-4 20-7z" />
                        </svg>
                        <span>Kirim Keluhan ke Chat Kunjungan</span>
                    </button>
                </form>
            @endif
        </div>
    </div>

    {{-- Modal Layar Penuh untuk ditunjukkan langsung ke Dokter --}}
    <div
        x-show="doctorViewOpen"
        x-cloak
        role="dialog"
        aria-modal="true"
        aria-label="Layar besar keluhan pasien untuk dokter"
        class="fixed inset-0 z-50 overflow-y-auto bg-[#FAFAF8] p-4 sm:p-8"
    >
        <div class="max-w-3xl mx-auto bg-white border-4 border-[#115E59] rounded-2xl p-6 sm:p-8 space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-4 border-b border-[#E2E8F0]">
                <div>
                    <p class="text-base font-bold text-[#115E59]">Tunjukkan layar ini kepada Dokter / Perawat</p>
                    <h3 class="text-2xl sm:text-3xl font-bold text-slate-900">
                        Keluhan Pasien{{ $patientName ? ' — ' . $patientName : '' }}
                    </h3>
                </div>
                <button
                    type="button"
                    x-ref="closeDoctorViewBtn"
                    @click="doctorViewOpen = false"
                    class="inline-flex items-center justify-center gap-2 min-h-[52px] px-5 py-3 rounded-lg bg-white border-2 border-slate-700 text-slate-900 text-base font-semibold hover:bg-slate-100 focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2"
                >
                    <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    <span>Tutup Layar Besar</span>
                </button>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="bg-teal-50 border-2 border-[#115E59] rounded-xl p-5 space-y-1.5">
                    <p class="text-base font-semibold text-[#115E59]">Bagian Tubuh yang Sakit</p>
                    <p class="text-2xl sm:text-3xl font-bold text-slate-900" x-text="selectedArea"></p>
                </div>
                <div class="bg-teal-50 border-2 border-[#115E59] rounded-xl p-5 space-y-1.5">
                    <p class="text-base font-semibold text-[#115E59]">Tingkat Rasa Sakit</p>
                    <p class="text-2xl sm:text-3xl font-bold text-slate-900" x-text="selectedLevel"></p>
                </div>
            </div>

            <div class="bg-[#FAFAF8] border-2 border-slate-400 rounded-xl p-5 space-y-1.5" x-show="extraNote.trim() !== ''">
                <p class="text-base font-semibold text-slate-700">Keterangan Pasien</p>
                <p class="text-xl font-bold text-slate-900" x-text="extraNote"></p>
            </div>

            @if ($profile)
                <div class="bg-white border-2 border-slate-700 rounded-xl p-5 space-y-1.5">
                    <p class="text-base font-semibold text-[#115E59]">Catatan Komunikasi untuk Dokter</p>
                    <p class="text-lg font-bold text-slate-900">
                        Cara komunikasi: {{ $methods->isNotEmpty() ? $methods->implode(', ') : 'Tulisan / Ketik Teks' }}
                        @if ($profile->needs_interpreter) • Perlu Juru Bahasa Isyarat @endif
                        @if ($profile->needs_companion) • Perlu Pendamping @endif
                    </p>
                </div>
            @endif
        </div>
    </div>
</section>
