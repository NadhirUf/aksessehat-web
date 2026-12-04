<x-app-layout>
    <x-slot name="title">Daftar Pasien</x-slot>

    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-semibold text-slate-900 leading-tight">Daftar pasien</h1>
                <p class="mt-1 text-base text-slate-700">Pilih pasien untuk melihat profil komunikasi dan riwayat kunjungan</p>
            </div>

            <a href="{{ route('pendamping.patients.create') }}"
               class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 min-h-12 px-5 py-3 text-lg font-semibold text-white bg-[#24553F] rounded-xl border-2 border-[#24553F] hover:bg-[#1B4130] focus:outline-none focus-visible:ring-[3px] focus-visible:ring-slate-900 focus-visible:ring-offset-2 focus-visible:ring-offset-white transition-colors duration-150 motion-reduce:transition-none">
                <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 5v14" />
                    <path d="M5 12h14" />
                </svg>
                <span>Tambah pasien baru</span>
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div role="status" class="flex items-start gap-3 p-4 text-lg font-medium text-emerald-950 bg-emerald-50 border-2 border-emerald-800 rounded-xl">
                    <svg class="w-5 h-5 shrink-0 mt-1 text-emerald-800" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M20 6 9 17l-5-5" />
                    </svg>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            <div class="space-y-4">
                @forelse ($patients as $patient)
                    @php
                        $profile = $patient->communicationProfile;
                        $methods = $profile
                            ? collect($profile->preferred_methods)->map(fn ($k) => \App\Support\CommunicationOptions::label('methods', $k))
                            : collect();
                    @endphp
                    <a href="{{ route('pendamping.patients.show', $patient) }}"
                       class="block p-5 sm:p-6 bg-white border-2 border-slate-800 border-l-4 border-l-[#24553F] rounded-2xl hover:bg-slate-50 focus:outline-none focus-visible:ring-[3px] focus-visible:ring-slate-900 focus-visible:ring-offset-2 focus-visible:ring-offset-[#F7F6F2] transition-colors duration-150 motion-reduce:transition-none">
                        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                            <div>
                                <h2 class="text-xl sm:text-2xl font-semibold text-slate-900">{{ $patient->name }}</h2>
                                <p class="mt-1 text-base text-slate-700 tabular-nums">
                                    Tanggal lahir: {{ $patient->birth_date ? \Illuminate\Support\Carbon::parse($patient->birth_date)->format('d-m-Y') : '-' }}
                                </p>
                            </div>

                            <span class="inline-flex items-center gap-1.5 text-base font-medium text-[#24553F] shrink-0">
                                <span>Lihat detail</span>
                                <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="m9 18 6-6-6-6" />
                                </svg>
                            </span>
                        </div>

                        @if ($profile)
                            <div class="mt-4 pt-4 border-t border-slate-200 flex flex-wrap gap-2">
                                @foreach ($methods as $methodLabel)
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#EFECE6] text-slate-900 text-sm sm:text-base font-medium border border-slate-300">
                                        <svg class="w-4 h-4 shrink-0 text-[#24553F]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                                        </svg>
                                        <span>{{ $methodLabel }}</span>
                                    </span>
                                @endforeach

                                @if ($profile->needs_interpreter)
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#FBF6EE] text-[#3B2810] text-sm sm:text-base font-medium border border-[#D5AD72]">
                                        <svg class="w-4 h-4 shrink-0 text-[#6B4E1B]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M18 11V6a2 2 0 0 0-2-2 2 2 0 0 0-2 2" />
                                            <path d="M14 10V4a2 2 0 0 0-2-2 2 2 0 0 0-2 2v2" />
                                            <path d="M10 10.5V6a2 2 0 0 0-2-2 2 2 0 0 0-2 2v8" />
                                            <path d="M18 8a2 2 0 1 1 4 0v6a8 8 0 0 1-8 8h-2c-2.8 0-4.5-.86-5.99-2.34l-3.6-3.6a2 2 0 0 1 2.83-2.82L7 15" />
                                        </svg>
                                        <span>Butuh juru bahasa isyarat</span>
                                    </span>
                                @endif
                            </div>
                        @endif
                    </a>
                @empty
                    <div class="p-6 bg-white border border-slate-200 rounded-2xl space-y-3">
                        <p class="text-xl font-semibold text-slate-900">Belum ada pasien</p>
                        <p class="text-base text-slate-700">Tekan tombol Tambah pasien baru untuk mencatat data dan cara berkomunikasi pasien</p>
                    </div>
                @endforelse
            </div>

            @if ($patients->hasPages())
                <div class="pt-2">
                    {{ $patients->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
