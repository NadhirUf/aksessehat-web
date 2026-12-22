@php
    $steps = [
        [
            'number' => 1,
            'tabId' => 'alur-tab-1',
            'panelId' => 'alur-panel-1',
            'title' => 'Siapkan profil komunikasi',
            'summary' => 'Pendamping mengisi data pasien dan profil komunikasi sebelum kunjungan: jenis disabilitas, cara komunikasi utama seperti BISINDO dan teks berukuran besar, kebutuhan juru bahasa isyarat, kebutuhan pendamping, serta catatan penting.',
            'details' => [
                'Mencatat cara komunikasi utama pasien (misalnya BISINDO atau teks berukuran besar).',
                'Menandai kebutuhan juru bahasa isyarat dan pendamping saat layanan.',
            ],
        ],
        [
            'number' => 2,
            'tabId' => 'alur-tab-2',
            'panelId' => 'alur-panel-2',
            'title' => 'Ajukan kunjungan dan layanan',
            'summary' => 'Buat jadwal kunjungan ke rumah sakit dan ajukan permintaan layanan sebelum datang. Pasien yang sudah memiliki akun juga dapat melihat kunjungannya serta mengajukan, mengubah, atau membatalkan permintaan layanan pada kunjungan terbuka.',
            'details' => [
                'Pilih rumah sakit tujuan dan catat jadwal kunjungan.',
                'Ajukan permintaan layanan sesuai kebutuhan pasien sebelum hari kedatangan.',
            ],
        ],
        [
            'number' => 3,
            'tabId' => 'alur-tab-3',
            'panelId' => 'alur-panel-3',
            'title' => 'Komunikasi tertulis di rumah sakit',
            'summary' => 'Selama kunjungan berstatus terjadwal, pendamping dan pasien dapat berkomunikasi secara tertulis lewat chat per kunjungan yang dilengkapi tombol Frasa Cepat.',
            'details' => [
                'Kirim kalimat kebutuhan umum dengan satu ketukan lewat Frasa Cepat.',
                'Ikuti percakapan tertulis per kunjungan secara tenang tanpa bergantung pada suara.',
            ],
        ],
    ];
@endphp

<section
    aria-labelledby="alur-tiga-langkah-heading"
    x-data="{
        activeStep: 1,
        announcement: '',
        stepTitles: {
            1: 'Siapkan profil komunikasi',
            2: 'Ajukan kunjungan dan layanan',
            3: 'Komunikasi tertulis di rumah sakit'
        },
        selectStep(step, shouldFocus = false) {
            this.activeStep = step;
            this.announcement = 'Langkah ' + step + ' dipilih: ' + this.stepTitles[step] + '.';
            if (shouldFocus) {
                this.$nextTick(() => {
                    const el = this.$refs['tab' + step];
                    if (el) el.focus();
                });
            }
        },
        moveStep(delta) {
            let next = this.activeStep + delta;
            if (next < 1) next = 3;
            if (next > 3) next = 1;
            this.selectStep(next, true);
        }
    }"
    class="py-10 sm:py-14 border-t border-[#E2E8F0]"
>
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <div class="max-w-3xl space-y-3">
            <h2 id="alur-tiga-langkah-heading" class="landing-heading text-2xl sm:text-3xl font-bold text-slate-900 leading-[1.2]">
                Alur 3 langkah layanan
            </h2>
            <p class="text-base sm:text-lg text-slate-800 leading-relaxed">
                Gunakan tombol tab atau panah kiri dan kanan untuk menelusuri tahapan dari persiapan hingga komunikasi di rumah sakit.
            </p>
        </div>

        <div class="bg-white border border-[#E2E8F0] rounded-2xl p-4 sm:p-6 space-y-6">
            {{-- Tab stepper --}}
            <div
                role="tablist"
                aria-label="Alur 3 langkah AksesSehat"
                class="grid grid-cols-1 md:grid-cols-3 gap-3"
            >
                @foreach ($steps as $step)
                    <button
                        type="button"
                        id="{{ $step['tabId'] }}"
                        x-ref="tab{{ $step['number'] }}"
                        role="tab"
                        aria-controls="{{ $step['panelId'] }}"
                        :aria-selected="(activeStep === {{ $step['number'] }}).toString()"
                        aria-selected="{{ $step['number'] === 1 ? 'true' : 'false' }}"
                        :tabindex="activeStep === {{ $step['number'] }} ? 0 : -1"
                        tabindex="{{ $step['number'] === 1 ? '0' : '-1' }}"
                        @click="selectStep({{ $step['number'] }})"
                        @keydown.arrow-right.prevent="moveStep(1)"
                        @keydown.arrow-left.prevent="moveStep(-1)"
                        @keydown.home.prevent="selectStep(1, true)"
                        @keydown.end.prevent="selectStep(3, true)"
                        :class="activeStep === {{ $step['number'] }}
                            ? 'bg-[#115E59] text-white border-[#115E59]'
                            : 'bg-[#FAFAF8] text-slate-900 border-slate-300 hover:bg-slate-100'"
                        class="flex flex-col items-start justify-between gap-2 min-h-[48px] p-4 rounded-xl border-2 text-left focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2 transition-colors duration-150"
                    >
                        <div class="flex items-center gap-2.5">
                            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                @if ($step['number'] === 1)
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A7 7 0 0112 15a7 7 0 016.879 2.804M15 10a3 3 0 11-6 0 3 3 0 016 0z" />
                                @elseif ($step['number'] === 2)
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                @else
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8m-8 4h5m-7 5l-3 2V5a2 2 0 012-2h14a2 2 0 012 2v12a2 2 0 01-2 2H6z" />
                                @endif
                            </svg>
                            <span class="text-base font-bold">
                                Langkah {{ $step['number'] }}: {{ $step['title'] }}
                            </span>
                        </div>

                        <span
                            x-show="activeStep === {{ $step['number'] }}"
                            @if ($step['number'] !== 1) x-cloak @endif
                            class="inline-flex items-center gap-1.5 text-base font-semibold underline underline-offset-4"
                        >
                            <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Langkah saat ini</span>
                        </span>
                    </button>
                @endforeach
            </div>

            {{-- Panel isi tiap langkah (tanpa JS, ketiga langkah tetap terbaca) --}}
            <div class="space-y-4">
                @foreach ($steps as $step)
                    <div
                        id="{{ $step['panelId'] }}"
                        role="tabpanel"
                        aria-labelledby="{{ $step['tabId'] }}"
                        tabindex="0"
                        x-show="activeStep === {{ $step['number'] }}"
                        class="bg-[#FAFAF8] border border-[#E2E8F0] rounded-xl p-5 sm:p-6 space-y-4 focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2"
                    >
                        <h3 class="landing-heading text-xl font-bold text-slate-900">
                            {{ $step['number'] }}. {{ $step['title'] }}
                        </h3>

                        <p class="text-base text-slate-800 leading-relaxed">
                            {{ $step['summary'] }}
                        </p>

                        <ul class="space-y-2.5 text-base text-slate-900">
                            @foreach ($step['details'] as $detail)
                                <li class="flex items-start gap-3">
                                    <svg class="w-5 h-5 text-[#115E59] shrink-0 mt-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span>{{ $detail }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>

            <p class="sr-only" aria-live="polite" x-text="announcement"></p>
        </div>
    </div>
</section>
