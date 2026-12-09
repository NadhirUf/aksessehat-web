@props([
    'profile' => null,
    'title' => 'Profil komunikasi',
    'emptyText' => 'Profil komunikasi belum diisi oleh pendamping.',
])

@php
    $disabilities = collect($profile?->disability_types ?? [])
        ->map(fn ($item) => \App\Models\CommunicationProfile::DISABILITY_TYPES[$item] ?? $item);
    $methods = collect($profile?->preferred_methods ?? [])
        ->map(fn ($item) => \App\Models\CommunicationProfile::PREFERRED_METHODS[$item] ?? $item);
@endphp

<section {{ $attributes->merge(['class' => 'bg-teal-50/70 border-2 border-teal-700 rounded-xl p-6 space-y-5']) }}>
    <div class="flex items-center gap-3">
        <svg class="w-6 h-6 text-teal-800 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8m-8 4h5m-7 5l-3 2V6a2 2 0 012-2h14a2 2 0 012 2v10a2 2 0 01-2 2H7z" />
        </svg>
        <h2 class="text-xl font-semibold text-slate-900">
            {{ $title }}
        </h2>
    </div>

    @if (! $profile)
        <p class="text-lg text-slate-800 leading-relaxed">
            {{ $emptyText }}
        </p>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="bg-white border border-slate-300 rounded-lg p-4 space-y-1">
                <p class="text-base font-medium text-slate-600">Jenis disabilitas</p>
                <p class="text-lg font-semibold text-slate-900 leading-relaxed">
                    {{ $disabilities->isNotEmpty() ? $disabilities->implode(', ') : 'Belum dipilih' }}
                </p>
            </div>

            <div class="bg-white border border-slate-300 rounded-lg p-4 space-y-1">
                <p class="text-base font-medium text-slate-600">Cara komunikasi utama</p>
                <p class="text-lg font-semibold text-slate-900 leading-relaxed">
                    {{ $methods->isNotEmpty() ? $methods->implode(', ') : 'Belum dipilih' }}
                </p>
            </div>

            <div class="bg-white border border-slate-300 rounded-lg p-4 space-y-1">
                <p class="text-base font-medium text-slate-600">Perlu juru bahasa isyarat</p>
                <p class="text-lg font-semibold text-slate-900">
                    {{ $profile->needs_interpreter ? 'Ya, perlu juru bahasa' : 'Tidak perlu' }}
                </p>
            </div>

            <div class="bg-white border border-slate-300 rounded-lg p-4 space-y-1">
                <p class="text-base font-medium text-slate-600">Perlu pendamping saat layanan</p>
                <p class="text-lg font-semibold text-slate-900">
                    {{ $profile->needs_companion ? 'Ya, perlu pendamping' : 'Tidak perlu' }}
                </p>
            </div>
        </div>

        <div class="bg-white border border-slate-300 rounded-lg p-4 space-y-1">
            <p class="text-base font-medium text-slate-600">Catatan komunikasi</p>
            <p class="text-lg text-slate-900 leading-relaxed whitespace-pre-line">
                {{ $profile->notes ?: 'Tidak ada catatan khusus.' }}
            </p>
        </div>
    @endif
</section>
