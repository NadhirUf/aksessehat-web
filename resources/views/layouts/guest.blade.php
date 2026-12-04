<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>AksesSehat</title>

        <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-ikon.jpeg') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-[#F7F6F2] text-slate-900">
        <div class="relative min-h-screen flex flex-col lg:flex-row lg:items-center lg:justify-end">
            <div class="w-full h-44 sm:h-48 lg:h-full lg:absolute lg:inset-0 bg-[#E9ECE9] overflow-hidden shrink-0">
                <img src="{{ asset('images/hero-rumah-sakit.jpeg') }}"
                     alt=""
                     width="1600"
                     height="900"
                     loading="eager"
                     class="w-full h-full object-cover object-center">
            </div>

            <main class="relative z-10 flex-1 lg:flex-none w-full lg:w-auto flex items-center justify-center p-4 sm:p-8 lg:py-10 lg:pe-12 xl:pe-20 bg-[#F7F6F2] lg:bg-transparent">
                <div class="w-full max-w-md lg:w-[28rem] bg-white border border-slate-200 border-t-4 border-t-[#24553F] rounded-2xl shadow-sm lg:shadow-lg p-6 sm:p-8">
                    <div class="mb-6">
                        <a href="/"
                           class="inline-flex items-center bg-[#F7F7F7] px-3.5 py-2 rounded-xl border border-slate-200 focus:outline-none focus-visible:ring-[3px] focus-visible:ring-slate-900 focus-visible:ring-offset-2 focus-visible:ring-offset-white">
                            <img src="{{ asset('images/logo-aksessehat.jpeg') }}"
                                 alt="AksesSehat"
                                 width="1584"
                                 height="418"
                                 loading="eager"
                                 class="h-9 sm:h-10 w-auto">
                        </a>
                    </div>

                    {{ $slot }}
                </div>
            </main>
        </div>
    </body>
</html>
