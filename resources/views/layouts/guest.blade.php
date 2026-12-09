
<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ isset($title) ? $title . ' — AksesSehat' : 'AksesSehat' }}</title>

        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>

    <body class="font-sans text-lg text-slate-900 antialiased login-page">
        <main class="login-main">
            <div class="login-background" aria-hidden="true" style="background-image: url('{{ asset('images/login-bg.jpg') }}')"></div>
            <div class="login-overlay" aria-hidden="true"></div>

            <div class="login-content">
                <div class="login-logo">
                    <a href="/" class="inline-flex items-center justify-center min-h-[48px] rounded-lg px-3 py-2 focus:outline-none focus-visible:ring-4 focus-visible:ring-teal-600 focus-visible:ring-offset-2">
                        <x-application-logo class="h-16 sm:h-20 w-auto" />
                    </a>
                </div>

                <div class="login-card">
                    {{ $slot }}
                </div>

                <p class="login-footer">
                    Akses layanan kesehatan yang inklusif untuk semua.
                </p>
            </div>
        </main>
    </body>
</html>
