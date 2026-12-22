@php
    $sampleProfileFields = [
        [
            'label' => 'Jenis disabilitas',
            'value' => 'Tuli / Gangguan Pendengaran',
        ],
        [
            'label' => 'Cara komunikasi utama',
            'value' => 'Bahasa Isyarat (BISINDO), Teks Berukuran Besar',
        ],
        [
            'label' => 'Perlu juru bahasa isyarat',
            'value' => 'Ya, perlu juru bahasa',
        ],
        [
            'label' => 'Perlu pendamping saat layanan',
            'value' => 'Ya, perlu pendamping',
        ],
    ];

    $stepperItems = [
        ['key' => 'diminta', 'order' => 1, 'label' => 'Diminta'],
        ['key' => 'diproses', 'order' => 2, 'label' => 'Diproses'],
        ['key' => 'selesai', 'order' => 3, 'label' => 'Selesai'],
    ];

    $panels = [
        ['key' => 'pendamping', 'panelId' => 'sim-panel-pendamping', 'tabId' => 'sim-tab-pendamping'],
        ['key' => 'petugas', 'panelId' => 'sim-panel-petugas', 'tabId' => 'sim-tab-petugas'],
    ];
@endphp

<section
    aria-labelledby="hero-simulasi-heading"
    x-data="{
        activeTab: 'pendamping',
        status: 'belum_ada',
        announcement: '',
        selectTab(tab, shouldFocus = false) {
            this.activeTab = tab;
            if (shouldFocus) {
                this.$nextTick(() => {
                    const target = tab === 'pendamping' ? this.$refs.tabPendamping : this.$refs.tabPetugas;
                    if (target) target.focus();
                });
            }
        },
        switchTabByArrow() {
            const nextTab = this.activeTab === 'pendamping' ? 'petugas' : 'pendamping';
            this.selectTab(nextTab, true);
        },
        stepOrder() {
            return { belum_ada: 0, diminta: 1, diproses: 2, selesai: 3 }[this.status] ?? 0;
        },
        submitRequest() {
            this.status = 'diminta';
            this.announcement = 'Permintaan layanan diajukan. Langkah saat ini: Diminta.';
        },
        processRequest() {
            this.status = 'diproses';
            this.announcement = 'Permintaan layanan sedang diproses petugas. Langkah saat ini: Diproses.';
        },
        completeRequest() {
            this.status = 'selesai';
            this.announcement = 'Permintaan layanan selesai ditangani. Langkah saat ini: Selesai.';
        },
        resetSimulation() {
            this.status = 'belum_ada';
            this.activeTab = 'pendamping';
            this.announcement = 'Simulasi diulang ke keadaan awal di Tampilan Pendamping. Belum ada permintaan layanan.';
        },
        pendampingStatusText() {
            return {
                belum_ada: 'Status: Belum ada permintaan layanan.',
                diminta: 'Status: Diminta. Menunggu petugas RS memproses permintaan.',
                diproses: 'Status: Diproses oleh petugas RS.',
                selesai: 'Status: Selesai ditangani.'
            }[this.status];
        },
        petugasStatusText() {
            return {
                belum_ada: 'Belum ada permintaan layanan diajukan dari Tampilan Pendamping.',
                diminta: 'Status: Diminta. Siap untuk diproses petugas.',
                diproses: 'Status: Diproses. Tandai selesai setelah layanan diberikan.',
                selesai: 'Status: Selesai. Permintaan layanan telah ditangani.'
            }[this.status];
        }
    }"
    class="bg-white border border-[#E2E8F0] rounded-2xl p-4 sm:p-6 space-y-5"
>
    {{-- Label jelas simulasi --}}
    <div class="flex items-center gap-2.5 px-4 py-3 rounded-xl bg-[#FAFAF8] border border-[#E2E8F0]">
        <svg class="w-5 h-5 text-[#115E59] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <h2 id="hero-simulasi-heading" class="text-base font-bold text-slate-900">
            Simulasi tampilan, data contoh
        </h2>
    </div>

    <noscript>
        <p class="px-4 py-3 rounded-xl bg-[#FAFAF8] border-2 border-slate-700 text-base text-slate-900 leading-relaxed">
            Simulasi ini membutuhkan JavaScript. Berikut keadaan awalnya.
        </p>
    </noscript>

    {{-- Tablist Pendamping & Petugas RS --}}
    <div
        role="tablist"
        aria-label="Pilih tampilan simulasi"
        class="grid grid-cols-1 sm:grid-cols-2 gap-2 p-1.5 rounded-xl bg-[#FAFAF8] border border-[#E2E8F0]"
    >
        <button
            type="button"
            id="sim-tab-pendamping"
            x-ref="tabPendamping"
            role="tab"
            aria-controls="sim-panel-pendamping"
            :aria-selected="(activeTab === 'pendamping').toString()"
            aria-selected="true"
            :tabindex="activeTab === 'pendamping' ? 0 : -1"
            tabindex="0"
            @click="selectTab('pendamping')"
            @keydown.arrow-right.prevent="switchTabByArrow()"
            @keydown.arrow-left.prevent="switchTabByArrow()"
            @keydown.home.prevent="selectTab('pendamping', true)"
            @keydown.end.prevent="selectTab('petugas', true)"
            :class="activeTab === 'pendamping'
                ? 'bg-[#115E59] text-white border-[#115E59]'
                : 'bg-white text-slate-900 border-slate-300 hover:bg-slate-100'"
            class="inline-flex items-center justify-center gap-2 min-h-[48px] px-4 py-2.5 rounded-lg border-2 text-base font-semibold focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2 transition-colors duration-150"
        >
            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
            <span>Tampilan Pendamping</span>
        </button>

        <button
            type="button"
            id="sim-tab-petugas"
            x-ref="tabPetugas"
            role="tab"
            aria-controls="sim-panel-petugas"
            :aria-selected="(activeTab === 'petugas').toString()"
            aria-selected="false"
            :tabindex="activeTab === 'petugas' ? 0 : -1"
            tabindex="-1"
            @click="selectTab('petugas')"
            @keydown.arrow-right.prevent="switchTabByArrow()"
            @keydown.arrow-left.prevent="switchTabByArrow()"
            @keydown.home.prevent="selectTab('pendamping', true)"
            @keydown.end.prevent="selectTab('petugas', true)"
            :class="activeTab === 'petugas'
                ? 'bg-[#115E59] text-white border-[#115E59]'
                : 'bg-white text-slate-900 border-slate-300 hover:bg-slate-100'"
            class="inline-flex items-center justify-center gap-2 min-h-[48px] px-4 py-2.5 rounded-lg border-2 text-base font-semibold focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2 transition-colors duration-150"
        >
            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
            </svg>
            <span>Tampilan Petugas RS</span>
        </button>
    </div>

    {{-- Panel tiap tab --}}
    @foreach ($panels as $panel)
        <div
            id="{{ $panel['panelId'] }}"
            role="tabpanel"
            aria-labelledby="{{ $panel['tabId'] }}"
            tabindex="0"
            @if ($panel['key'] === 'pendamping')
                x-show="activeTab === 'pendamping'"
            @else
                hidden
                :hidden="activeTab !== 'petugas'"
                x-show="activeTab === 'petugas'"
                style="display: none;"
            @endif
            class="space-y-4 rounded-xl focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2"
        >
            {{-- Kartu profil komunikasi pasien contoh (identik di kedua tab, paling atas) --}}
            <section
                aria-label="Profil komunikasi pasien contoh"
                class="bg-teal-50 border-2 border-[#115E59] rounded-xl p-4 sm:p-5 space-y-4"
            >
                <div class="flex items-start gap-3">
                    <svg class="w-6 h-6 text-[#115E59] shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8m-8 4h5m-7 5l-3 2V6a2 2 0 012-2h14a2 2 0 012 2v10a2 2 0 01-2 2H7z" />
                    </svg>
                    <div class="min-w-0">
                        <h3 class="text-lg font-bold text-slate-900">
                            Profil komunikasi
                        </h3>
                        <p class="text-base text-slate-800">
                            Pasien contoh: Budi Santoso (fiktif)
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @foreach ($sampleProfileFields as $field)
                        <div class="bg-white border border-slate-300 rounded-lg p-3.5 space-y-1">
                            <p class="text-base font-medium text-slate-700">{{ $field['label'] }}</p>
                            <p class="text-base font-bold text-slate-900 leading-snug">{{ $field['value'] }}</p>
                        </div>
                    @endforeach
                </div>

                <div class="bg-white border border-slate-300 rounded-lg p-3.5 space-y-1">
                    <p class="text-base font-medium text-slate-700">Catatan komunikasi</p>
                    <p class="text-base text-slate-900 leading-relaxed">
                        Mohon gunakan teks berukuran besar atau juru bahasa isyarat BISINDO saat pendaftaran dan pemeriksaan.
                    </p>
                </div>
            </section>

            {{-- Permintaan layanan sesuai tab aktif --}}
            @if ($panel['key'] === 'pendamping')
                <div class="bg-[#FAFAF8] border border-[#E2E8F0] rounded-xl p-4 space-y-3">
                    <div class="space-y-1">
                        <h3 class="text-lg font-bold text-slate-900">
                            Permintaan layanan sebelum datang
                        </h3>
                        <p class="text-base text-slate-800">
                            Jenis layanan: <span class="font-semibold text-slate-900">Juru Bahasa Isyarat</span>
                        </p>
                        <p class="text-base font-semibold text-[#115E59]" x-text="pendampingStatusText()">
                            Status: Belum ada permintaan layanan.
                        </p>
                    </div>

                    <button
                        type="button"
                        hidden
                        :hidden="status !== 'belum_ada'"
                        x-show="status === 'belum_ada'"
                        style="display: none;"
                        @click="submitRequest()"
                        class="inline-flex items-center justify-center gap-2 min-h-[48px] w-full sm:w-auto px-5 py-3 rounded-lg bg-[#115E59] text-white text-base font-semibold hover:bg-[#0F4F4B] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2 transition-colors duration-150"
                    >
                        <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                        </svg>
                        <span>Ajukan permintaan layanan</span>
                    </button>
                </div>
            @else
                <div class="bg-[#FAFAF8] border border-[#E2E8F0] rounded-xl p-4 space-y-3">
                    <div class="space-y-1">
                        <h3 class="text-lg font-bold text-slate-900">
                            Permintaan layanan pasien
                        </h3>
                        <p class="text-base text-slate-800">
                            Jenis layanan: <span class="font-semibold text-slate-900">Juru Bahasa Isyarat</span>
                        </p>
                        <p class="text-base font-semibold text-[#115E59]" x-text="petugasStatusText()">
                            Belum ada permintaan layanan diajukan dari Tampilan Pendamping.
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-3">
                        <button
                            type="button"
                            hidden
                            :hidden="status !== 'diminta'"
                            x-show="status === 'diminta'"
                            style="display: none;"
                            @click="processRequest()"
                            class="inline-flex items-center justify-center gap-2 min-h-[48px] w-full sm:w-auto px-5 py-3 rounded-lg bg-[#115E59] text-white text-base font-semibold hover:bg-[#0F4F4B] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2 transition-colors duration-150"
                        >
                            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                            </svg>
                            <span>Proses</span>
                        </button>

                        <button
                            type="button"
                            hidden
                            :hidden="status !== 'diproses'"
                            x-show="status === 'diproses'"
                            style="display: none;"
                            @click="completeRequest()"
                            class="inline-flex items-center justify-center gap-2 min-h-[48px] w-full sm:w-auto px-5 py-3 rounded-lg bg-[#115E59] text-white text-base font-semibold hover:bg-[#0F4F4B] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2 transition-colors duration-150"
                        >
                            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Selesaikan</span>
                        </button>
                    </div>
                </div>
            @endif
        </div>
    @endforeach

    {{-- Stepper status bersama: Diminta -> Diproses -> Selesai --}}
    <div class="pt-4 border-t border-[#E2E8F0] space-y-3">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <h3 class="text-base font-bold text-slate-900">
                Tahapan status layanan
            </h3>

            <button
                type="button"
                hidden
                :hidden="false"
                x-show="true"
                style="display: none;"
                @click="resetSimulation()"
                class="inline-flex items-center justify-center gap-2 min-h-[48px] px-4 py-2 rounded-lg bg-white border-2 border-slate-700 text-slate-900 text-base font-semibold hover:bg-slate-100 focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2 transition-colors duration-150"
            >
                <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
                <span>Ulangi simulasi</span>
            </button>
        </div>

        <ol class="grid grid-cols-1 sm:grid-cols-3 gap-3" aria-label="Tahapan permintaan layanan">
            @foreach ($stepperItems as $step)
                <li
                    :aria-current="status === '{{ $step['key'] }}' ? 'step' : null"
                    :class="status === '{{ $step['key'] }}'
                        ? 'border-[#115E59] bg-teal-50 text-slate-900'
                        : (stepOrder() > {{ $step['order'] }}
                            ? 'border-[#115E59] bg-white text-slate-900'
                            : 'border-slate-300 bg-white text-slate-800')"
                    class="rounded-xl border-2 p-3 space-y-1.5"
                >
                    <div class="flex items-center gap-2">
                        {{-- Ikon aktif --}}
                        <svg
                            x-show="status === '{{ $step['key'] }}'"
                            x-cloak
                            class="w-5 h-5 text-[#115E59] shrink-0"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2.25"
                            aria-hidden="true"
                        >
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>

                        {{-- Ikon sudah dilewati --}}
                        <svg
                            x-show="status !== '{{ $step['key'] }}' && stepOrder() > {{ $step['order'] }}"
                            x-cloak
                            class="w-5 h-5 text-[#115E59] shrink-0"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            aria-hidden="true"
                        >
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                        </svg>

                        {{-- Ikon menunggu (tampil juga saat tanpa JS) --}}
                        <svg
                            x-show="status !== '{{ $step['key'] }}' && stepOrder() < {{ $step['order'] }}"
                            class="w-5 h-5 text-slate-600 shrink-0"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            aria-hidden="true"
                        >
                            <circle cx="12" cy="12" r="9" />
                        </svg>

                        <p class="text-base font-bold text-slate-900">
                            {{ $step['order'] }}. {{ $step['label'] }}
                        </p>
                    </div>

                    <p
                        x-show="status === '{{ $step['key'] }}'"
                        x-cloak
                        class="text-base font-bold text-[#115E59]"
                    >
                        Langkah saat ini
                    </p>
                    <p
                        x-show="status !== '{{ $step['key'] }}' && stepOrder() > {{ $step['order'] }}"
                        x-cloak
                        class="text-base font-medium text-slate-800"
                    >
                        Sudah dilewati
                    </p>
                    <p
                        x-show="status !== '{{ $step['key'] }}' && stepOrder() < {{ $step['order'] }}"
                        class="text-base text-slate-700"
                    >
                        Menunggu
                    </p>
                </li>
            @endforeach
        </ol>

        <p class="sr-only" aria-live="polite" x-text="announcement"></p>
    </div>
</section>
