<header class="bg-white border-b border-[#E2E8F0]">
    <nav aria-label="Navigasi utama" class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between gap-3 py-3 min-h-[72px]">
            {{-- Logo --}}
            <a
                href="{{ url('/') }}"
                aria-label="AksesSehat — Beranda"
                class="inline-flex items-center min-h-[48px] px-2 -ms-2 rounded-lg focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2 shrink-0"
            >
                <x-application-logo variant="nav" class="block h-10 w-auto" />
            </a>

            {{-- Desktop Navigation Links --}}
            <div class="hidden lg:flex lg:items-center lg:gap-2">
                <a
                    href="#beranda"
                    class="inline-flex items-center min-h-[48px] px-4 py-2 rounded-lg text-base font-semibold text-slate-900 hover:bg-slate-100 hover:text-[#115E59] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2 transition-colors duration-150"
                >
                    Beranda
                </a>
                <a
                    href="#cara-kerja"
                    class="inline-flex items-center min-h-[48px] px-4 py-2 rounded-lg text-base font-semibold text-slate-900 hover:bg-slate-100 hover:text-[#115E59] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2 transition-colors duration-150"
                >
                    Cara Kerja
                </a>
            </div>

            {{-- Desktop Controls & Auth Actions --}}
            <div class="hidden lg:flex lg:items-center lg:gap-3">
                {{-- Kontrol Ukuran Teks A / A+ --}}
                <div role="group" aria-label="Ukuran teks" class="inline-flex items-center gap-1.5 p-1 rounded-lg bg-[#FAFAF8] border border-[#E2E8F0]">
                    <button
                        type="button"
                        @click="setTextSize('normal')"
                        :aria-pressed="(!largeText).toString()"
                        aria-label="Ukuran teks normal"
                        :class="!largeText ? 'bg-[#115E59] text-white border-[#115E59] underline underline-offset-4' : 'bg-white text-slate-900 border-slate-300 hover:bg-slate-100'"
                        class="inline-flex items-center justify-center gap-1.5 min-h-[48px] min-w-[48px] px-3 py-2 rounded-md border text-base font-semibold focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2 transition-colors duration-150"
                    >
                        <svg class="h-5 w-5 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 19h4m8 0h4M6 19 11 5h2l5 14M8.5 13h7" />
                        </svg>
                        <span>A</span>
                    </button>
                    <button
                        type="button"
                        @click="setTextSize('large')"
                        :aria-pressed="largeText.toString()"
                        aria-label="Ukuran teks lebih besar"
                        :class="largeText ? 'bg-[#115E59] text-white border-[#115E59] underline underline-offset-4' : 'bg-white text-slate-900 border-slate-300 hover:bg-slate-100'"
                        class="inline-flex items-center justify-center gap-1.5 min-h-[48px] min-w-[48px] px-3 py-2 rounded-md border text-base font-semibold focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2 transition-colors duration-150"
                    >
                        <svg class="h-5 w-5 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 18h3m6 0h3M4.5 18 8.5 7h1l4 11M6.25 13.5h5.5M18 8v6m-3-3h6" />
                        </svg>
                        <span>A+</span>
                    </button>
                </div>

                @if (Route::has('login'))
                    @auth
                        <a
                            href="{{ route('dashboard') }}"
                            class="inline-flex items-center justify-center gap-2 min-h-[48px] px-5 py-2.5 rounded-lg bg-[#115E59] text-white text-base font-semibold hover:bg-[#0F4F4B] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2 transition-colors duration-150"
                        >
                            <svg class="h-5 w-5 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-4 0h4" />
                            </svg>
                            <span>Dashboard</span>
                        </a>
                    @else
                        <a
                            href="{{ route('login') }}"
                            class="inline-flex items-center justify-center gap-2 min-h-[48px] px-5 py-2.5 rounded-lg bg-white border-2 border-slate-700 text-slate-900 text-base font-semibold hover:bg-slate-100 focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2 transition-colors duration-150"
                        >
                            <svg class="h-5 w-5 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4M10 17l5-5-5-5M15 12H3" />
                            </svg>
                            <span>Masuk</span>
                        </a>

                        @if (Route::has('register'))
                            <a
                                href="{{ route('register') }}"
                                class="inline-flex items-center justify-center gap-2 min-h-[48px] px-5 py-2.5 rounded-lg bg-[#115E59] text-white text-base font-semibold hover:bg-[#0F4F4B] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2 transition-colors duration-150"
                            >
                                <svg class="h-5 w-5 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2m8-10a4 4 0 100-8 4 4 0 000 8zm8 1v6m-3-3h6" />
                                </svg>
                                <span>Daftar</span>
                            </a>
                        @endif
                    @endauth
                @endif
            </div>

            {{-- Mobile Menu Toggle (360px friendly) --}}
            <div class="flex items-center lg:hidden">
                <button
                    type="button"
                    @click="mobileMenuOpen = !mobileMenuOpen"
                    :aria-expanded="mobileMenuOpen.toString()"
                    aria-controls="landing-mobile-menu"
                    class="inline-flex items-center justify-center gap-2 min-h-[48px] px-4 py-2 rounded-lg bg-white border border-slate-700 text-base font-semibold text-slate-900 hover:bg-slate-100 focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2 transition-colors duration-150"
                >
                    <svg x-show="!mobileMenuOpen" class="h-5 w-5 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg x-show="mobileMenuOpen" x-cloak class="h-5 w-5 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    <span>Menu</span>
                </button>
            </div>
        </div>

        {{-- Mobile Drawer --}}
        <div
            id="landing-mobile-menu"
            x-show="mobileMenuOpen"
            x-cloak
            class="lg:hidden border-t border-[#E2E8F0] py-4 space-y-4"
        >
            <div class="flex flex-col gap-2">
                <a
                    href="#beranda"
                    @click="mobileMenuOpen = false"
                    class="inline-flex items-center min-h-[48px] px-3 py-2 rounded-lg text-base font-semibold text-slate-900 hover:bg-slate-100 focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2"
                >
                    Beranda
                </a>
                <a
                    href="#cara-kerja"
                    @click="mobileMenuOpen = false"
                    class="inline-flex items-center min-h-[48px] px-3 py-2 rounded-lg text-base font-semibold text-slate-900 hover:bg-slate-100 focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2"
                >
                    Cara Kerja
                </a>
            </div>

            <div class="pt-3 border-t border-[#E2E8F0]">
                <p class="text-base font-semibold text-slate-900 mb-2">Ukuran teks</p>
                <div role="group" aria-label="Ukuran teks seluler" class="grid grid-cols-2 gap-2">
                    <button
                        type="button"
                        @click="setTextSize('normal')"
                        :aria-pressed="(!largeText).toString()"
                        aria-label="Ukuran teks normal"
                        :class="!largeText ? 'bg-[#115E59] text-white border-[#115E59] underline underline-offset-4' : 'bg-white text-slate-900 border-slate-300 hover:bg-slate-100'"
                        class="inline-flex items-center justify-center gap-2 min-h-[48px] px-4 py-2 rounded-lg border text-base font-semibold focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2"
                    >
                        <svg class="h-5 w-5 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 19h4m8 0h4M6 19 11 5h2l5 14M8.5 13h7" />
                        </svg>
                        <span>A Normal</span>
                    </button>
                    <button
                        type="button"
                        @click="setTextSize('large')"
                        :aria-pressed="largeText.toString()"
                        aria-label="Ukuran teks lebih besar"
                        :class="largeText ? 'bg-[#115E59] text-white border-[#115E59] underline underline-offset-4' : 'bg-white text-slate-900 border-slate-300 hover:bg-slate-100'"
                        class="inline-flex items-center justify-center gap-2 min-h-[48px] px-4 py-2 rounded-lg border text-base font-semibold focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2"
                    >
                        <svg class="h-5 w-5 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 18h3m6 0h3M4.5 18 8.5 7h1l4 11M6.25 13.5h5.5M18 8v6m-3-3h6" />
                        </svg>
                        <span>A+ Besar</span>
                    </button>
                </div>
            </div>

            @if (Route::has('login'))
                <div class="pt-3 border-t border-[#E2E8F0] flex flex-col gap-3">
                    @auth
                        <a
                            href="{{ route('dashboard') }}"
                            class="inline-flex items-center justify-center gap-2 min-h-[48px] w-full px-5 py-3 rounded-lg bg-[#115E59] text-white text-base font-semibold hover:bg-[#0F4F4B] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2"
                        >
                            <svg class="h-5 w-5 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-4 0h4" />
                            </svg>
                            <span>Dashboard</span>
                        </a>
                    @else
                        <a
                            href="{{ route('login') }}"
                            class="inline-flex items-center justify-center gap-2 min-h-[48px] w-full px-5 py-3 rounded-lg bg-white border-2 border-slate-700 text-slate-900 text-base font-semibold hover:bg-slate-100 focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2"
                        >
                            <svg class="h-5 w-5 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4M10 17l5-5-5-5M15 12H3" />
                            </svg>
                            <span>Masuk</span>
                        </a>

                        @if (Route::has('register'))
                            <a
                                href="{{ route('register') }}"
                                class="inline-flex items-center justify-center gap-2 min-h-[48px] w-full px-5 py-3 rounded-lg bg-[#115E59] text-white text-base font-semibold hover:bg-[#0F4F4B] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2"
                            >
                                <svg class="h-5 w-5 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2m8-10a4 4 0 100-8 4 4 0 000 8zm8 1v6m-3-3h6" />
                                </svg>
                                <span>Daftar</span>
                            </a>
                        @endif
                    @endauth
                </div>
            @endif
        </div>
    </nav>
</header>
