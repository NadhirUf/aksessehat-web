@php
    $petugasSiap = false;

    $roles = [
        [
            'key' => 'admin',
            'title' => 'Admin',
            'description' => 'Mengelola data rumah sakit, akun petugas, pendamping, dan pasien, serta Frasa Cepat.',
            'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z',
            'iconSecondary' => 'M15 12a3 3 0 11-6 0 3 3 0 016 0z',
        ],
        [
            'key' => 'pendamping',
            'title' => 'Pendamping',
            'description' => 'Mendaftar sendiri; mengelola data pasien dan profil komunikasinya; membuatkan akun pasien; membuat kunjungan; mengajukan permintaan layanan; ikut chat.',
            'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z',
            'iconSecondary' => null,
        ],
        [
            'key' => 'pasien',
            'title' => 'Pasien',
            'description' => 'Masuk dengan akun; melihat kunjungannya; mengajukan, mengubah, atau membatalkan permintaan layanan sendiri; ikut chat.',
            'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z',
            'iconSecondary' => null,
        ],
        [
            'key' => 'petugas',
            'title' => 'Petugas RS',
            'description' => 'Akun dibuat admin; melihat profil komunikasi pasien; memproses dan menyelesaikan permintaan layanan; ikut chat.',
            'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4',
            'iconSecondary' => null,
        ],
    ];
@endphp

<section id="cara-kerja" aria-labelledby="cara-kerja-heading" class="py-10 sm:py-14 border-t border-[#E2E8F0]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <div class="max-w-3xl space-y-3">
            <h2 id="cara-kerja-heading" class="landing-heading text-2xl sm:text-3xl font-bold text-slate-900 leading-[1.2]">
                Cara kerja: Siapa melakukan apa
            </h2>
            <p class="text-base sm:text-lg text-slate-800 leading-relaxed">
                Setiap peran memiliki tugas yang jelas agar persiapan kunjungan hingga komunikasi di rumah sakit berjalan tertib.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach ($roles as $role)
                <article class="bg-white border border-[#E2E8F0] rounded-2xl p-6 space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <span class="inline-flex items-center justify-center w-[48px] h-[48px] rounded-xl bg-white border-2 border-[#115E59] text-[#115E59] shrink-0">
                                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $role['icon'] }}" />
                                    @if ($role['iconSecondary'])
                                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $role['iconSecondary'] }}" />
                                    @endif
                                </svg>
                            </span>
                            <h3 class="landing-heading text-xl font-bold text-slate-900">
                                {{ $role['title'] }}
                            </h3>
                        </div>

                        @if ($role['key'] === 'petugas' && ! $petugasSiap)
                            <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-slate-100 border border-slate-400 text-base font-semibold text-slate-900">
                                <svg class="w-5 h-5 text-slate-800 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>Segera hadir</span>
                            </span>
                        @endif
                    </div>

                    <p class="text-base text-slate-800 leading-relaxed">
                        {{ $role['description'] }}
                    </p>
                </article>
            @endforeach
        </div>
    </div>
</section>
