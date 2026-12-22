<!DOCTYPE html>
<html lang="id" class="app-root" x-data="appShell()" :class="{ 'is-large-text': largeText }">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ isset($title) ? $title . ' — AksesSehat' : 'AksesSehat' }}</title>

        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

        <!-- Fonts -->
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

                window.appShell = function () {
                    var initialLarge = false;
                    try {
                        initialLarge = window.localStorage.getItem('aksessehat_text_size') === 'large';
                    } catch (e) {
                        initialLarge = document.documentElement.classList.contains('is-large-text');
                    }

                    return {
                        largeText: initialLarge,
                        setTextSize: function (mode) {
                            this.largeText = mode === 'large';
                            document.documentElement.classList.toggle('is-large-text', this.largeText);
                            try {
                                window.localStorage.setItem('aksessehat_text_size', this.largeText ? 'large' : 'normal');
                            } catch (e) {
                                // Tetap berjalan normal bila localStorage tidak tersedia.
                            }
                        }
                    };
                };
            })();
        </script>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            [x-cloak] {
                display: none !important;
            }

            html.app-root {
                font-size: 18px;
                background-color: #FAFAF8;
                color: #0F172A;
                font-family: 'Atkinson Hyperlegible', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            }

            html.app-root.is-large-text {
                font-size: 21px;
            }

            .app-heading {
                font-family: 'Plus Jakarta Sans', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            }

            @media (prefers-reduced-motion: reduce) {
                html.app-root *,
                html.app-root *::before,
                html.app-root *::after {
                    animation-duration: 0.01ms !important;
                    animation-iteration-count: 1 !important;
                    transition-duration: 0.01ms !important;
                    scroll-behavior: auto !important;
                }
            }
        </style>
    </head>
    <body class="text-base text-slate-900 bg-[#FAFAF8] antialiased overflow-x-hidden">
        <a
            href="#main-content"
            class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-50 focus:inline-flex focus:items-center focus:min-h-[48px] focus:px-5 focus:py-3 focus:bg-[#115E59] focus:text-white focus:text-base focus:font-semibold focus:rounded-lg focus:ring-4 focus:ring-[#115E59] focus:ring-offset-2"
        >
            Langsung ke konten utama
        </a>

        <div class="min-h-screen flex flex-col">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white border-b border-[#E2E8F0]">
                    <div class="max-w-6xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main id="main-content" tabindex="-1" class="flex-1 w-full max-w-6xl mx-auto focus:outline-none">
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
