@props([
    'profile' => null,
    'title' => 'Profil komunikasi',
    'emptyText' => 'Profil komunikasi belum diisi oleh pendamping.',
    'showFullscreenButton' => true,
    'patientName' => null,
])

@php
    $disabilities = collect($profile?->disability_types ?? [])
        ->map(fn ($item) => \App\Models\CommunicationProfile::DISABILITY_TYPES[$item] ?? $item);
    $methods = collect($profile?->preferred_methods ?? [])
        ->map(fn ($item) => \App\Models\CommunicationProfile::PREFERRED_METHODS[$item] ?? $item);

    $profileItems = $profile ? [
        [
            'label' => 'Jenis disabilitas',
            'value' => $disabilities->isNotEmpty() ? $disabilities->implode(', ') : 'Belum dipilih',
        ],
        [
            'label' => 'Cara komunikasi utama',
            'value' => $methods->isNotEmpty() ? $methods->implode(', ') : 'Belum dipilih',
        ],
        [
            'label' => 'Perlu juru bahasa isyarat',
            'value' => $profile->needs_interpreter ? 'Ya, perlu juru bahasa' : 'Tidak perlu',
        ],
        [
            'label' => 'Perlu pendamping saat layanan',
            'value' => $profile->needs_companion ? 'Ya, perlu pendamping' : 'Tidak perlu',
        ],
    ] : [];
@endphp

<section
    x-data="{ fullscreenOpen: false }"
    @keydown.escape.window="fullscreenOpen = false"
    {{ $attributes->merge(['class' => 'bg-teal-50/70 border-2 border-[#115E59] rounded-2xl p-6 space-y-5']) }}
>
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="flex items-center gap-3">
            <svg class="w-6 h-6 text-[#115E59] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8m-8 4h5m-7 5l-3 2V6a2 2 0 012-2h14a2 2 0 012 2v10a2 2 0 01-2 2H7z" />
            </svg>
            <h2 class="text-xl font-bold text-slate-900">
                {{ $title }}
            </h2>
        </div>

        @if ($profile && $showFullscreenButton)
            <button
                type="button"
                hidden
                :hidden="false"
                x-show="true"
                style="display: none;"
                @click="fullscreenOpen = true; $nextTick(() => $refs.closeFullscreenBtn?.focus())"
                class="inline-flex items-center justify-center gap-2 min-h-[48px] px-4 py-2.5 rounded-lg bg-[#115E59] text-white text-base font-semibold hover:bg-[#0F4F4B] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2 transition-colors duration-150"
            >
                <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5v-4m0 4h-4m4 0l-5-5" />
                </svg>
                <span>Perbesar untuk Ditunjukkan</span>
            </button>
        @endif
    </div>

    @if (! $profile)
        <p class="text-lg text-slate-800 leading-relaxed">
            {{ $emptyText }}
        </p>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            @foreach ($profileItems as $item)
                <div class="bg-white border border-slate-300 rounded-xl p-4 space-y-1">
                    <p class="text-base font-medium text-slate-700">{{ $item['label'] }}</p>
                    <p class="text-lg font-bold text-slate-900 leading-relaxed">{{ $item['value'] }}</p>
                </div>
            @endforeach
        </div>

        <div class="bg-white border border-slate-300 rounded-xl p-4 space-y-1">
            <p class="text-base font-medium text-slate-700">Catatan komunikasi</p>
            <p class="text-lg text-slate-900 leading-relaxed whitespace-pre-line">{{ $profile->notes ?: 'Tidak ada catatan khusus.' }}</p>
        </div>

        @if ($showFullscreenButton)
            <div
                x-show="fullscreenOpen"
                x-cloak
                role="dialog"
                aria-modal="true"
                aria-label="Tampilan besar kartu profil komunikasi untuk ditunjukkan ke petugas"
                class="fixed inset-0 z-50 overflow-y-auto bg-[#FAFAF8] p-4 sm:p-8"
            >
                <div class="max-w-3xl mx-auto bg-white border-4 border-[#115E59] rounded-2xl p-6 sm:p-8 space-y-6">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-4 border-b border-[#E2E8F0]">
                        <div class="space-y-1">
                            <p class="text-base font-bold text-[#115E59]">
                                Tunjukkan layar ini kepada petugas rumah sakit
                            </p>
                            <h3 class="text-2xl sm:text-3xl font-bold text-slate-900">
                                {{ $patientName ? 'Profil Komunikasi — ' . $patientName : $title }}
                            </h3>
                        </div>

                        <button
                            type="button"
                            x-ref="closeFullscreenBtn"
                            @click="fullscreenOpen = false"
                            class="inline-flex items-center justify-center gap-2 min-h-[52px] px-5 py-3 rounded-lg bg-white border-2 border-slate-700 text-slate-900 text-base font-semibold hover:bg-slate-100 focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2"
                        >
                            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                            <span>Tutup Tampilan Besar</span>
                        </button>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach ($profileItems as $item)
                            <div class="bg-teal-50 border-2 border-[#115E59] rounded-xl p-5 space-y-1.5">
                                <p class="text-base font-semibold text-[#115E59]">{{ $item['label'] }}</p>
                                <p class="text-xl sm:text-2xl font-bold text-slate-900 leading-snug">{{ $item['value'] }}</p>
                            </div>
                        @endforeach
                    </div>

                    <div class="bg-[#FAFAF8] border-2 border-slate-400 rounded-xl p-5 space-y-1.5">
                        <p class="text-base font-semibold text-slate-700">Catatan komunikasi</p>
                        <p class="text-xl font-bold text-slate-900 leading-relaxed whitespace-pre-line">{{ $profile->notes ?: 'Tidak ada catatan khusus.' }}</p>
                    </div>
                </div>
            </div>
        @endif
    @endif
</section>
