@php
    $commitments = [
        [
            'title' => 'Huruf minimal 18px',
            'description' => 'Ukuran huruf dasar dimulai dari 18px dengan tombol A dan A+ untuk memperbesar teks.',
            'icon' => 'M4 19h4m8 0h4M6 19 11 5h2l5 14M8.5 13h7',
        ],
        [
            'title' => 'Tombol minimal 48px',
            'description' => 'Setiap tombol, tab, dan tautan memiliki tinggi minimal 48px agar mudah dipilih.',
            'icon' => 'M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5',
        ],
        [
            'title' => 'Selalu ikon dan teks',
            'description' => 'Status, tahapan, dan aksi selalu memakai ikon dan teks yang jelas, bukan warna saja.',
            'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
        ],
        [
            'title' => 'Navigasi keyboard penuh',
            'description' => 'Seluruh kontrol dapat dijangkau dengan Tab dan panah dengan garis fokus yang tebal.',
            'icon' => 'M4 6h16a2 2 0 012 2v8a2 2 0 01-2 2H4a2 2 0 01-2-2V8a2 2 0 012-2zm3 4h.01M11 10h.01M15 10h.01M8 14h8',
        ],
        [
            'title' => 'Hormati reduced-motion',
            'description' => 'Transisi dan animasi otomatis dikurangi saat pengaturan prefers-reduced-motion aktif.',
            'icon' => 'M10 9v6m4-6v6m7-3a9 9 0 11-18 0 9 9 0 0118 0z',
        ],
        [
            'title' => 'Tanpa suara',
            'description' => 'Seluruh informasi dan komunikasi disampaikan secara visual dan tertulis tanpa suara.',
            'icon' => 'M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15zM17 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2',
        ],
    ];
@endphp

<section aria-labelledby="komitmen-aksesibilitas-heading" class="py-10 sm:py-14 border-t border-[#E2E8F0]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <div class="max-w-3xl space-y-3">
            <h2 id="komitmen-aksesibilitas-heading" class="landing-heading text-2xl sm:text-3xl font-bold text-slate-900 leading-[1.2]">
                Komitmen aksesibilitas
            </h2>
            <p class="text-base sm:text-lg text-slate-800 leading-relaxed">
                Prinsip di bawah ini benar-benar diterapkan langsung pada tampilan dan komponen AksesSehat.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach ($commitments as $item)
                <article class="bg-white border border-[#E2E8F0] rounded-2xl p-6 space-y-3">
                    <div class="flex items-center gap-3">
                        <span class="inline-flex items-center justify-center w-[48px] h-[48px] rounded-xl bg-white border-2 border-[#115E59] text-[#115E59] shrink-0">
                            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}" />
                            </svg>
                        </span>
                        <h3 class="landing-heading text-lg font-bold text-slate-900">
                            {{ $item['title'] }}
                        </h3>
                    </div>

                    <p class="text-base text-slate-800 leading-relaxed">
                        {{ $item['description'] }}
                    </p>
                </article>
            @endforeach
        </div>
    </div>
</section>
