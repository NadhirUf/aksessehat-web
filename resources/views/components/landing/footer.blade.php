<footer id="tentang" class="bg-white border-t border-[#E2E8F0] mt-auto">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
        <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-6">
            <div class="max-w-2xl space-y-2">
                <h2 class="landing-heading text-xl font-bold text-slate-900">
                    Tentang AksesSehat
                </h2>
                <p class="text-base text-slate-800 leading-relaxed">
                    AksesSehat membantu Teman Tuli dan tuna wicara menyiapkan profil komunikasi (termasuk BISINDO, teks besar, kebutuhan juru bahasa, pendamping, dan catatan), mencatat kunjungan rumah sakit, mengajukan permintaan layanan sebelum kedatangan, serta berkomunikasi melalui chat per kunjungan dengan Frasa Cepat saat petugas memproses permintaan layanan.
                </p>
            </div>

            <div class="shrink-0">
                @if (Route::has('login'))
                    @auth
                        <a
                            href="{{ route('dashboard') }}"
                            class="inline-flex items-center justify-center gap-2 min-h-[48px] px-5 py-2.5 rounded-lg bg-[#115E59] text-white text-base font-semibold hover:bg-[#0F4F4B] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2 transition-colors duration-150"
                        >
                            <svg class="h-5 w-5 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-4 0h4" />
                            </svg>
                            <span>Buka Dashboard</span>
                        </a>
                    @else
                        <a
                            href="{{ route('login') }}"
                            class="inline-flex items-center justify-center gap-2 min-h-[48px] px-5 py-2.5 rounded-lg bg-white border-2 border-slate-700 text-slate-900 text-base font-semibold hover:bg-slate-100 focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2 transition-colors duration-150"
                        >
                            <svg class="h-5 w-5 shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4M10 17l5-5-5-5M15 12H3" />
                            </svg>
                            <span>Masuk ke Akun</span>
                        </a>
                    @endauth
                @endif
            </div>
        </div>
    </div>
</footer>
