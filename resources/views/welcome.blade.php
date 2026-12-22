<!DOCTYPE html>
<html lang="id" class="landing-root" x-data="landingPage()" :class="{ 'is-large-text': largeText }">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="AksesSehat membantu Teman Tuli dan tuna wicara berkomunikasi jelas dengan layanan rumah sakit melalui profil komunikasi, permintaan layanan, dan chat tertulis.">

        <title>AksesSehat — Komunikasi Layanan Rumah Sakit yang Inklusif</title>

        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

        {{-- Fonts via Bunny Fonts dengan fallback sistem --}}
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

                window.landingPage = function () {
                    var initialLarge = false;
                    try {
                        initialLarge = window.localStorage.getItem('aksessehat_text_size') === 'large';
                    } catch (e) {
                        initialLarge = document.documentElement.classList.contains('is-large-text');
                    }

                    return {
                        largeText: initialLarge,
                        mobileMenuOpen: false,
                        setTextSize: function (mode) {
                            this.largeText = mode === 'large';
                            document.documentElement.classList.toggle('is-large-text', this.largeText);
                            try {
                                window.localStorage.setItem('aksessehat_text_size', this.largeText ? 'large' : 'normal');
                            } catch (e) {
                                // Tetap berjalan normal bila localStorage tidak tersedia atau diblokir.
                            }
                        }
                    };
                };
            })();
        </script>

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            [x-cloak] {
                display: none !important;
            }

            html.landing-root {
                font-size: 18px;
                background-color: #FAFAF8;
                color: #0F172A;
                font-family: 'Atkinson Hyperlegible', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            }

            html.landing-root.is-large-text {
                font-size: 21px;
            }

            .landing-heading {
                font-family: 'Plus Jakarta Sans', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            }

            @media (prefers-reduced-motion: reduce) {
                html.landing-root *,
                html.landing-root *::before,
                html.landing-root *::after {
                    animation-duration: 0.01ms !important;
                    animation-iteration-count: 1 !important;
                    transition-duration: 0.01ms !important;
                    scroll-behavior: auto !important;
                }
            }
        </style>
    </head>
    <body class="min-h-screen flex flex-col bg-[#FAFAF8] text-slate-900 antialiased overflow-x-hidden">
        <a
            href="#main-content"
            class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:inline-flex focus:items-center focus:min-h-[48px] focus:px-5 focus:py-3 focus:bg-[#115E59] focus:text-white focus:text-base focus:font-semibold focus:rounded-lg focus:ring-4 focus:ring-[#115E59] focus:ring-offset-2"
        >
            Langsung ke konten utama
        </a>

        <x-landing.navbar />

        <main id="main-content" tabindex="-1" class="flex-1 focus:outline-none">
            <x-landing.hero />
            <x-landing.masalah-solusi />
            <x-landing.cara-kerja />
            <x-landing.alur-tiga-langkah />
            <x-landing.demo-frasa-cepat />
            <x-landing.komitmen-aksesibilitas />
        </main>

        <x-landing.footer />
    </body>
</html>
