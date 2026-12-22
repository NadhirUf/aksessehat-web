@php
    $samplePhrases = [
        'Saya membutuhkan juru bahasa isyarat.',
        'Saya belum mengerti, tolong jelaskan dengan tulisan.',
        'Saya merasa pusing.',
        'Obat ini untuk apa?',
    ];

    $initialMessages = [
        [
            'sender' => 'Petugas RS (contoh)',
            'role' => 'petugas',
            'text' => 'Selamat datang di Poli Umum. Silakan sampaikan kebutuhan Anda secara tertulis.',
        ],
        [
            'sender' => 'Pendamping / Pasien (contoh)',
            'role' => 'pasien',
            'text' => 'Saya membutuhkan juru bahasa isyarat.',
        ],
    ];
@endphp

<section
    aria-labelledby="demo-frasa-cepat-heading"
    x-data="{
        extraMessages: [],
        announcement: '',
        sendPhrase(phrase) {
            this.extraMessages.push({
                sender: 'Pendamping / Pasien (contoh)',
                text: phrase
            });
            this.announcement = 'Pesan contoh ditambahkan ke percakapan: ' + phrase;
        },
        resetDemo() {
            this.extraMessages = [];
            this.announcement = 'Percakapan simulasi dikembalikan ke contoh awal.';
        }
    }"
    class="py-10 sm:py-14 border-t border-[#E2E8F0]"
>
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <div class="max-w-3xl space-y-3">
            <div class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg bg-white border border-[#E2E8F0] text-base font-bold text-slate-900">
                <svg class="w-5 h-5 text-[#115E59] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>Simulasi tampilan</span>
            </div>

            <h2 id="demo-frasa-cepat-heading" class="landing-heading text-2xl sm:text-3xl font-bold text-slate-900 leading-[1.2]">
                Demo Frasa Cepat mini
            </h2>
            <p class="text-base sm:text-lg text-slate-800 leading-relaxed">
                Pilih salah satu tombol Frasa Cepat untuk melihat bagaimana pesan tertulis langsung masuk ke percakapan kunjungan.
            </p>
        </div>

        <noscript>
            <p class="px-4 py-3 rounded-xl bg-white border-2 border-slate-700 text-base text-slate-900 leading-relaxed">
                Simulasi tombol membutuhkan JavaScript. Berikut contoh percakapan awalnya.
            </p>
        </noscript>

        <div class="bg-white border border-[#E2E8F0] rounded-2xl p-4 sm:p-6 grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            {{-- Daftar tombol Frasa Cepat --}}
            <div class="lg:col-span-5 space-y-4">
                <h3 class="landing-heading text-xl font-bold text-slate-900">
                    Contoh tombol Frasa Cepat
                </h3>

                <div class="space-y-3">
                    @foreach ($samplePhrases as $phrase)
                        <button
                            type="button"
                            hidden
                            :hidden="false"
                            x-show="true"
                            style="display: none;"
                            @click="sendPhrase(@js($phrase))"
                            class="w-full inline-flex items-center gap-3 min-h-[48px] px-4 py-3 rounded-xl bg-[#FAFAF8] border-2 border-[#115E59] text-left text-base font-semibold text-slate-900 hover:bg-teal-50 focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2 transition-colors duration-150"
                        >
                            <svg class="w-5 h-5 text-[#115E59] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                            </svg>
                            <span>{{ $phrase }}</span>
                        </button>
                    @endforeach
                </div>

                {{-- Daftar teks statis saat tanpa JS --}}
                <noscript>
                    <ul class="space-y-2 text-base text-slate-800">
                        @foreach ($samplePhrases as $phrase)
                            <li class="flex items-start gap-2 px-3 py-2 rounded-lg bg-[#FAFAF8] border border-[#E2E8F0]">
                                <svg class="w-5 h-5 text-[#115E59] shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8m-8 4h5m-7 5l-3 2V5a2 2 0 012-2h14a2 2 0 012 2v12a2 2 0 01-2 2H6z" />
                                </svg>
                                <span>{{ $phrase }}</span>
                            </li>
                        @endforeach
                    </ul>
                </noscript>
            </div>

            {{-- Panel percakapan simulasi --}}
            <div class="lg:col-span-7 bg-[#FAFAF8] border border-[#E2E8F0] rounded-xl p-4 sm:p-5 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-3 border-b border-[#E2E8F0]">
                    <div class="flex items-center gap-2.5">
                        <svg class="w-5 h-5 text-[#115E59] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8m-8 4h5m-7 5l-3 2V5a2 2 0 012-2h14a2 2 0 012 2v12a2 2 0 01-2 2H6z" />
                        </svg>
                        <h3 class="text-lg font-bold text-slate-900">
                            Percakapan kunjungan (contoh)
                        </h3>
                    </div>

                    <button
                        type="button"
                        hidden
                        :hidden="false"
                        x-show="true"
                        style="display: none;"
                        @click="resetDemo()"
                        class="inline-flex items-center justify-center gap-2 min-h-[48px] px-4 py-2 rounded-lg bg-white border-2 border-slate-700 text-base font-semibold text-slate-900 hover:bg-slate-100 focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2 transition-colors duration-150"
                    >
                        <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                        <span>Ulangi demo</span>
                    </button>
                </div>

                <div class="space-y-3" aria-label="Daftar pesan percakapan contoh">
                    @foreach ($initialMessages as $message)
                        <div class="rounded-xl p-4 {{ $message['role'] === 'pasien' ? 'bg-teal-50 border-2 border-[#115E59]' : 'bg-white border border-slate-300' }} space-y-1">
                            <p class="text-base font-bold text-slate-900">
                                {{ $message['sender'] }}
                            </p>
                            <p class="text-base text-slate-900 leading-relaxed">
                                {{ $message['text'] }}
                            </p>
                        </div>
                    @endforeach

                    <template x-for="(msg, index) in extraMessages" :key="index">
                        <div class="rounded-xl p-4 bg-teal-50 border-2 border-[#115E59] space-y-1">
                            <p class="text-base font-bold text-slate-900" x-text="msg.sender"></p>
                            <p class="text-base text-slate-900 leading-relaxed" x-text="msg.text"></p>
                        </div>
                    </template>
                </div>

                <p class="sr-only" aria-live="polite" x-text="announcement"></p>
            </div>
        </div>
    </div>
</section>
