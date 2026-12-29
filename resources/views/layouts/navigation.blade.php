<nav x-data="{ open: false }" aria-label="Navigasi utama" class="bg-white border-b border-slate-200">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between min-h-[68px] gap-4">
            <div class="flex items-stretch">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a
                        href="{{ route(Auth::user()->dashboardRoute()) }}"
                        class="inline-flex items-center min-h-[48px] px-2 -ms-2 rounded-lg focus:outline-none focus-visible:ring-4 focus-visible:ring-teal-600 focus-visible:ring-offset-2 transition-colors duration-150"
                    >
                        <x-application-logo variant="nav" class="block h-10 md:h-11 w-auto" />
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden lg:ms-8 lg:flex lg:items-stretch lg:gap-2">
                    <x-nav-link :href="route(Auth::user()->dashboardRoute())" :active="request()->routeIs('admin.dashboard', 'petugas.dashboard', 'pendamping.dashboard', 'pasien.dashboard')">
                        Dashboard
                    </x-nav-link>
                    @if (Auth::user()->role === 'admin')
                        <x-nav-link :href="route('admin.rumah-sakit.index')" :active="request()->routeIs('admin.rumah-sakit.*')">
                            Rumah Sakit
                        </x-nav-link>
                        <x-nav-link :href="route('admin.petugas.index')" :active="request()->routeIs('admin.petugas.*')">
                            Petugas
                        </x-nav-link>
                        <x-nav-link :href="route('admin.pendamping.index')" :active="request()->routeIs('admin.pendamping.*')">
                            Pendamping
                        </x-nav-link>
                        <x-nav-link :href="route('admin.pasien.index')" :active="request()->routeIs('admin.pasien.*')">
                            Pasien
                        </x-nav-link>
                        <x-nav-link :href="route('admin.frasa.index')" :active="request()->routeIs('admin.frasa.*')">
                            Frasa Cepat
                        </x-nav-link>
                    @endif
                    @if (Auth::user()->role === 'petugas')
                        <x-nav-link :href="route('petugas.kunjungan.index')" :active="request()->routeIs('petugas.kunjungan.*')">
                            Kunjungan RS
                        </x-nav-link>
                        @if (Auth::user()->hospital_id)
                            <x-nav-link :href="route('queue.board', Auth::user()->hospital_id)" :active="request()->routeIs('queue.board')">
                                Layar Antrean
                            </x-nav-link>
                        @endif
                    @endif
                    @if (Auth::user()->role === 'pendamping')
                        <x-nav-link :href="route('pendamping.pasien.index')" :active="request()->routeIs('pendamping.pasien.*')">
                            Pasien Saya
                        </x-nav-link>
                        <x-nav-link :href="route('pendamping.kunjungan.index')" :active="request()->routeIs('pendamping.kunjungan.*')">
                            Kunjungan Saya
                        </x-nav-link>
                    @endif
                    @if (Auth::user()->role === 'pasien')
                        <x-nav-link :href="route('pasien.kunjungan.index')" :active="request()->routeIs('pasien.kunjungan.*')">
                            Kunjungan
                        </x-nav-link>
                        <x-nav-link :href="route('profile.edit')" :active="request()->routeIs('profile.edit')">
                            Profil
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <!-- Settings & Text Size Controls -->
            <div class="hidden lg:flex lg:items-center lg:gap-3 lg:ms-4">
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

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button
                            type="button"
                            class="inline-flex items-center gap-2 min-h-[48px] px-3 py-2 border border-slate-300 text-base font-medium rounded-lg text-slate-800 bg-white hover:bg-slate-50 hover:text-slate-900 focus:outline-none focus-visible:ring-4 focus-visible:ring-teal-600 transition-colors duration-150"
                        >
                            <span>{{ Auth::user()->name }}</span>
                            <svg class="h-4 w-4 text-slate-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            Profil
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link
                                :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();"
                            >
                                Keluar
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Mobile Menu Button -->
            <div class="flex items-center lg:hidden">
                <button
                    type="button"
                    @click="open = ! open"
                    :aria-expanded="open.toString()"
                    aria-controls="mobile-nav-menu"
                    class="inline-flex items-center gap-2 min-h-[48px] px-3 py-2 rounded-lg border border-slate-300 text-base font-medium text-slate-900 bg-white hover:bg-slate-100 focus:outline-none focus-visible:ring-4 focus-visible:ring-teal-600 transition-colors duration-150"
                >
                    <svg class="h-5 w-5 text-slate-700" aria-hidden="true" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    <span>Menu</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div id="mobile-nav-menu" :class="{'block': open, 'hidden': ! open}" class="hidden lg:hidden border-t border-slate-200 bg-white">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route(Auth::user()->dashboardRoute())" :active="request()->routeIs('admin.dashboard', 'petugas.dashboard', 'pendamping.dashboard', 'pasien.dashboard')">
                Dashboard
            </x-responsive-nav-link>
            @if (Auth::user()->role === 'admin')
                <x-responsive-nav-link :href="route('admin.rumah-sakit.index')" :active="request()->routeIs('admin.rumah-sakit.*')">
                    Rumah Sakit
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.petugas.index')" :active="request()->routeIs('admin.petugas.*')">
                    Petugas
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.pendamping.index')" :active="request()->routeIs('admin.pendamping.*')">
                    Pendamping
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.pasien.index')" :active="request()->routeIs('admin.pasien.*')">
                    Pasien
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.frasa.index')" :active="request()->routeIs('admin.frasa.*')">
                    Frasa Cepat
                </x-responsive-nav-link>
            @endif
            @if (Auth::user()->role === 'petugas')
                <x-responsive-nav-link :href="route('petugas.kunjungan.index')" :active="request()->routeIs('petugas.kunjungan.*')">
                    Kunjungan RS
                </x-responsive-nav-link>
                @if (Auth::user()->hospital_id)
                    <x-responsive-nav-link :href="route('queue.board', Auth::user()->hospital_id)" :active="request()->routeIs('queue.board')">
                        Layar Antrean
                    </x-responsive-nav-link>
                @endif
            @endif
            @if (Auth::user()->role === 'pendamping')
                <x-responsive-nav-link :href="route('pendamping.pasien.index')" :active="request()->routeIs('pendamping.pasien.*')">
                    Pasien Saya
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('pendamping.kunjungan.index')" :active="request()->routeIs('pendamping.kunjungan.*')">
                    Kunjungan Saya
                </x-responsive-nav-link>
            @endif
            @if (Auth::user()->role === 'pasien')
                <x-responsive-nav-link :href="route('pasien.kunjungan.index')" :active="request()->routeIs('pasien.kunjungan.*')">
                    Kunjungan
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('profile.edit')" :active="request()->routeIs('profile.edit')">
                    Profil
                </x-responsive-nav-link>
            @endif
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-3 border-t border-slate-200">
            <div class="px-4 pb-3">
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

            <div class="px-4 pb-2 pt-3 border-t border-slate-200">
                <div class="font-semibold text-lg text-slate-900">{{ Auth::user()->name }}</div>
                <div class="text-base text-slate-600">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-2 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    Profil
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link
                        :href="route('logout')"
                        onclick="event.preventDefault(); this.closest('form').submit();"
                    >
                        Keluar
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
