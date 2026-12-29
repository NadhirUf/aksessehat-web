<!DOCTYPE html>
<html lang="id" class="ticket-root" x-data="ticketShell()" :class="{ 'is-large-text': largeText }">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title ?? 'Tiket Antrian Kunjungan' }} — AksesSehat</title>
        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:600,700|atkinson-hyperlegible:400,700&display=swap" rel="stylesheet" />
        <script>
            (function () {
                var isLarge = false;
                try {
                    isLarge = window.localStorage.getItem('aksessehat_text_size') === 'large';
                } catch (e) {
                    isLarge = false;
                }
                if (isLarge) {
                    document.documentElement.classList.add('is-large-text');
                }
                window.ticketShell = function () {
                    return {
                        largeText: isLarge,
                        setTextSize: function (mode) {
                            this.largeText = mode === 'large';
                            document.documentElement.classList.toggle('is-large-text', this.largeText);
                            try {
                                window.localStorage.setItem('aksessehat_text_size', this.largeText ? 'large' : 'normal');
                            } catch (e) {}
                        }
                    };
                };
            })();
        </script>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            [x-cloak] { display: none !important; }
            html.ticket-root {
                font-size: 18px;
                background-color: #FAFAF8;
                color: #0F172A;
                font-family: 'Atkinson Hyperlegible', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            }
            html.ticket-root.is-large-text { font-size: 21px; }
            .ticket-heading { font-family: 'Plus Jakarta Sans', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; }
            @media (prefers-reduced-motion: reduce) {
                html.ticket-root *, html.ticket-root *::before, html.ticket-root *::after {
                    animation-duration: 0.01ms !important;
                    animation-iteration-count: 1 !important;
                    transition-duration: 0.01ms !important;
                }
            }
        </style>
    </head>
    <body class="min-h-screen bg-[#FAFAF8] text-slate-900 antialiased overflow-x-hidden">
        <header class="bg-white border-b border-[#E2E8F0]">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 py-3 flex flex-wrap items-center justify-between gap-3">
                <a
                    href="{{ Auth::check() ? route(Auth::user()->dashboardRoute()) : url('/') }}"
                    class="inline-flex items-center gap-2 min-h-[48px] px-3 py-2 rounded-lg text-base font-semibold text-slate-900 hover:bg-slate-100 focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2"
                >
                    <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                    <span>{{ Auth::check() ? 'Kembali ke Dashboard' : 'Beranda AksesSehat' }}</span>
                </a>

                <div role="group" aria-label="Ukuran teks" class="inline-flex items-center gap-1.5 p-1 rounded-lg bg-[#FAFAF8] border border-[#E2E8F0]">
                    <button
                        type="button"
                        @click="setTextSize('normal')"
                        :aria-pressed="(!largeText).toString()"
                        aria-label="Ukuran teks normal"
                        :class="!largeText ? 'bg-[#115E59] text-white border-[#115E59]' : 'bg-white text-slate-900 border-slate-300'"
                        class="inline-flex items-center justify-center min-h-[48px] min-w-[48px] px-3 py-2 rounded-md border text-base font-semibold focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2"
                    >A</button>
                    <button
                        type="button"
                        @click="setTextSize('large')"
                        :aria-pressed="largeText.toString()"
                        aria-label="Ukuran teks lebih besar"
                        :class="largeText ? 'bg-[#115E59] text-white border-[#115E59]' : 'bg-white text-slate-900 border-slate-300'"
                        class="inline-flex items-center justify-center min-h-[48px] min-w-[48px] px-3 py-2 rounded-md border text-base font-semibold focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2"
                    >A+</button>
                </div>
            </div>
        </header>

        <main class="max-w-3xl mx-auto px-4 sm:px-6 py-6 sm:py-8 space-y-6">
            {{ $slot }}
        </main>
    </body>
</html>
