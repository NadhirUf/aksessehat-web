<section id="beranda" aria-labelledby="hero-heading" class="py-10 sm:py-16 lg:py-20">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">
            <div class="lg:col-span-6 min-w-0">
                <h1 id="hero-heading" class="landing-heading text-3xl sm:text-4xl font-bold tracking-normal leading-[1.2] text-slate-900">
                    Komunikasi layanan rumah sakit yang jelas untuk Teman Tuli dan tuna wicara.
                </h1>

                <p class="mt-6 text-lg sm:text-xl text-slate-800 leading-relaxed max-w-2xl">
                    Siapkan kebutuhan komunikasi sebelum berkunjung agar layanan berjalan lebih tenang. Pendamping dan pasien dapat menyampaikan informasi dan berdiskusi lewat pesan tertulis.
                </p>

                <ul class="mt-8 space-y-5" aria-label="Kemampuan utama layanan">
                    <li class="flex items-center gap-4 text-base sm:text-lg text-slate-900">
                        <span class="inline-flex items-center justify-center w-[48px] h-[48px] rounded-xl bg-white border-2 border-[#115E59] text-[#115E59] shrink-0">
                            <svg class="h-6 w-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A7 7 0 0112 15a7 7 0 016.879 2.804M15 10a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </span>
                        <span class="font-semibold">Profil komunikasi</span>
                    </li>
                    <li class="flex items-center gap-4 text-base sm:text-lg text-slate-900">
                        <span class="inline-flex items-center justify-center w-[48px] h-[48px] rounded-xl bg-white border-2 border-[#115E59] text-[#115E59] shrink-0">
                            <svg class="h-6 w-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </span>
                        <span class="font-semibold">Permintaan layanan sebelum datang</span>
                    </li>
                    <li class="flex items-center gap-4 text-base sm:text-lg text-slate-900">
                        <span class="inline-flex items-center justify-center w-[48px] h-[48px] rounded-xl bg-white border-2 border-[#115E59] text-[#115E59] shrink-0">
                            <svg class="h-6 w-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8m-8 4h5m-7 5l-3 2V5a2 2 0 012-2h14a2 2 0 012 2v12a2 2 0 01-2 2H6z" />
                            </svg>
                        </span>
                        <span class="font-semibold">Chat tertulis dengan Frasa Cepat</span>
                    </li>
                </ul>

                <div class="mt-10 flex flex-col items-start gap-3">
                    @if (Route::has('login'))
                        @auth
                            <a
                                href="{{ route('dashboard') }}"
                                class="inline-flex items-center justify-center gap-2 min-h-[48px] px-6 py-3 rounded-lg bg-[#115E59] text-white text-lg font-semibold hover:bg-[#0F4F4B] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2 transition-colors duration-150"
                            >
                                <svg class="h-5 w-5 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                </svg>
                                <span>Buka Dashboard</span>
                            </a>
                        @else
                            @if (Route::has('register'))
                                <a
                                    href="{{ route('register') }}"
                                    class="inline-flex items-center justify-center gap-2 min-h-[48px] px-6 py-3 rounded-lg bg-[#115E59] text-white text-lg font-semibold hover:bg-[#0F4F4B] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2 transition-colors duration-150"
                                >
                                    <svg class="h-5 w-5 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2m8-10a4 4 0 100-8 4 4 0 000 8zm8 1v6m-3-3h6" />
                                    </svg>
                                    <span>Daftar sebagai Pendamping</span>
                                </a>
                            @endif

                            <a
                                href="{{ route('login') }}"
                                class="inline-flex items-center gap-2 min-h-[48px] px-2 py-2 rounded-lg text-base font-semibold text-[#115E59] underline underline-offset-4 hover:text-[#0F4F4B] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2 transition-colors duration-150"
                            >
                                <svg class="h-5 w-5 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4M10 17l5-5-5-5M15 12H3" />
                                </svg>
                                <span>Sudah punya akun? Masuk</span>
                            </a>
                        @endauth
                    @endif
                </div>
            </div>

            <div class="lg:col-span-6 min-w-0">
                <x-landing.hero-simulasi />
            </div>
        </div>
    </div>
</section>
