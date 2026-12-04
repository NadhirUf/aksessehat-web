<x-app-layout>
    <x-slot name="title">Beranda Pendamping</x-slot>

    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <h1 class="text-2xl sm:text-3xl font-semibold text-slate-900 leading-tight">Beranda Pendamping</h1>
            <p class="text-base sm:text-lg text-slate-700">Kelola data pasien dan profil komunikasi sebelum berkunjung ke rumah sakit</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-start">
                <section aria-labelledby="ringkasan-pasien-judul"
                         class="md:col-span-5 bg-white border border-slate-200 border-l-4 border-l-[#24553F] rounded-2xl p-6 shadow-sm">
                    <div class="flex items-center gap-2 text-slate-700">
                        <svg class="w-5 h-5 shrink-0 text-[#24553F]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                            <circle cx="9" cy="7" r="4" />
                            <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                        </svg>
                        <h2 id="ringkasan-pasien-judul" class="text-lg font-medium text-slate-800">Pasien yang Anda dampingi</h2>
                    </div>

                    <p class="mt-4 text-5xl font-semibold text-slate-900 tabular-nums leading-none">{{ $patientCount }}</p>
                    <p class="mt-3 text-base text-slate-600">Terhubung langsung dengan akun pendamping ini</p>
                </section>

                <section aria-labelledby="aksi-cepat-judul"
                         class="md:col-span-7 bg-white border border-slate-200 rounded-2xl p-6 shadow-sm space-y-5">
                    <div>
                        <h2 id="aksi-cepat-judul" class="text-xl font-semibold text-slate-900">Langkah cepat</h2>
                        <p class="mt-1 text-base text-slate-700">Buka daftar pasien atau catat profil komunikasi pasien baru</p>
                    </div>

                    <div class="flex flex-col gap-3">
                        <a href="{{ route('pendamping.patients.index') }}"
                           class="w-full inline-flex items-center justify-center gap-3 min-h-14 px-6 py-3.5 text-lg font-semibold text-white bg-[#24553F] rounded-xl border-2 border-[#24553F] hover:bg-[#1B4130] focus:outline-none focus-visible:ring-[3px] focus-visible:ring-slate-900 focus-visible:ring-offset-2 focus-visible:ring-offset-white transition-colors duration-150 motion-reduce:transition-none">
                            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M8 6h13" />
                                <path d="M8 12h13" />
                                <path d="M8 18h13" />
                                <path d="M3 6h.01" />
                                <path d="M3 12h.01" />
                                <path d="M3 18h.01" />
                            </svg>
                            <span>Lihat daftar pasien</span>
                        </a>

                        <a href="{{ route('pendamping.patients.create') }}"
                           class="w-full inline-flex items-center justify-center gap-3 min-h-14 px-6 py-3.5 text-lg font-semibold text-slate-900 bg-[#EFECE6] rounded-xl border-2 border-slate-800 hover:bg-slate-200 focus:outline-none focus-visible:ring-[3px] focus-visible:ring-slate-900 focus-visible:ring-offset-2 focus-visible:ring-offset-white transition-colors duration-150 motion-reduce:transition-none">
                            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 5v14" />
                                <path d="M5 12h14" />
                            </svg>
                            <span>Tambah pasien baru</span>
                        </a>
                    </div>
                </section>
            </div>

            <section aria-labelledby="panduan-singkat-judul"
                     class="bg-white border border-slate-200 border-l-4 border-l-[#D5AD72] rounded-2xl p-6 shadow-sm">
                <div class="flex items-center gap-2 text-slate-900">
                    <svg class="w-5 h-5 shrink-0 text-[#24553F]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                    </svg>
                    <h2 id="panduan-singkat-judul" class="text-lg font-semibold text-slate-900">Siapkan sebelum tiba di loket</h2>
                </div>
                <p class="mt-2 text-base text-slate-700 leading-relaxed">
                    Pastikan cara berkomunikasi utama pasien dan kebutuhan juru bahasa isyarat sudah tercatat agar petugas rumah sakit dapat langsung menyesuaikan layanan.
                </p>
            </section>
        </div>
    </div>
</x-app-layout>
