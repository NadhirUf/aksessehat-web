@php
    $profile = $patient->communicationProfile;
    $yesNo = fn ($value) => $value ? 'Ya' : 'Tidak';
    $birthDate = $patient->birth_date
        ? \Illuminate\Support\Carbon::parse($patient->birth_date)->format('d-m-Y')
        : '-';
@endphp

<x-app-layout>
    <x-slot name="title">{{ $patient->name }}</x-slot>

    <x-slot name="header">
        <div class="flex flex-col gap-2">
            <a href="{{ route('pendamping.patients.index') }}"
               class="inline-flex items-center gap-2 self-start min-h-12 px-3 -ms-3 rounded-lg text-base font-medium text-[#24553F] hover:bg-slate-100 focus:outline-none focus-visible:ring-[3px] focus-visible:ring-slate-900 focus-visible:ring-offset-2 focus-visible:ring-offset-white transition-colors duration-150 motion-reduce:transition-none">
                <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m15 18-6-6 6-6" />
                </svg>
                <span>Kembali ke daftar</span>
            </a>
            <h1 class="text-2xl sm:text-3xl font-semibold text-slate-900 leading-tight">{{ $patient->name }}</h1>
            <p class="text-base text-slate-700 tabular-nums">Tanggal lahir: {{ $birthDate }}</p>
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
            @if (session('error'))
                <div role="alert" class="flex items-start gap-3 p-4 text-lg font-medium text-red-950 bg-red-50 border-2 border-red-800 rounded-xl">
                    <svg class="w-5 h-5 shrink-0 mt-1 text-red-800" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="10" />
                        <path d="M12 8v4" />
                        <path d="M12 16h.01" />
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-start">
                <div class="md:col-span-7 space-y-6">
                    <section aria-labelledby="profil-komunikasi-judul"
                             class="bg-white border border-slate-200 border-l-4 border-l-[#24553F] rounded-2xl p-6 shadow-sm space-y-5">
                        <div class="flex items-center gap-2 border-b border-slate-200 pb-4">
                            <svg class="w-5 h-5 shrink-0 text-[#24553F]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                            </svg>
                            <h2 id="profil-komunikasi-judul" class="text-xl font-semibold text-slate-900">Profil komunikasi</h2>
                        </div>

                        @if ($profile)
                            <dl class="space-y-5">
                                <div>
                                    <dt class="text-sm font-medium text-slate-600">Jenis disabilitas</dt>
                                    <dd class="mt-1 text-lg font-medium text-slate-900">
                                        {{ collect($profile->disability_types)->map(fn ($k) => \App\Support\CommunicationOptions::label('disability', $k))->implode(', ') }}
                                    </dd>
                                </div>

                                <div>
                                    <dt class="text-sm font-medium text-slate-600">Cara berkomunikasi</dt>
                                    <dd class="mt-2 flex flex-wrap gap-2">
                                        @foreach ((array) $profile->preferred_methods as $methodKey)
                                            <span class="inline-flex items-center px-3.5 py-2 rounded-lg bg-[#EFECE6] text-slate-900 text-base font-medium border border-slate-300">
                                                {{ \App\Support\CommunicationOptions::label('methods', $methodKey) }}
                                            </span>
                                        @endforeach
                                    </dd>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-1">
                                    <div class="p-4 rounded-xl border {{ $profile->needs_interpreter ? 'bg-[#FBF6EE] border-[#D5AD72] text-[#3B2810]' : 'bg-slate-50 border-slate-200 text-slate-900' }}">
                                        <dt class="text-sm font-medium {{ $profile->needs_interpreter ? 'text-[#5C4115]' : 'text-slate-600' }}">Butuh juru bahasa isyarat</dt>
                                        <dd class="mt-1 inline-flex items-center gap-2 text-lg font-semibold">
                                            @if ($profile->needs_interpreter)
                                                <svg class="w-5 h-5 shrink-0 text-[#6B4E1B]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M20 6 9 17l-5-5" />
                                                </svg>
                                            @else
                                                <svg class="w-5 h-5 shrink-0 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M5 12h14" />
                                                </svg>
                                            @endif
                                            <span>{{ $yesNo($profile->needs_interpreter) }}</span>
                                        </dd>
                                    </div>

                                    <div class="p-4 rounded-xl border {{ $profile->needs_companion ? 'bg-[#24553F]/5 border-[#24553F]/30 text-slate-900' : 'bg-slate-50 border-slate-200 text-slate-900' }}">
                                        <dt class="text-sm font-medium text-slate-600">Butuh didampingi</dt>
                                        <dd class="mt-1 inline-flex items-center gap-2 text-lg font-semibold">
                                            @if ($profile->needs_companion)
                                                <svg class="w-5 h-5 shrink-0 text-[#24553F]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M20 6 9 17l-5-5" />
                                                </svg>
                                            @else
                                                <svg class="w-5 h-5 shrink-0 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M5 12h14" />
                                                </svg>
                                            @endif
                                            <span>{{ $yesNo($profile->needs_companion) }}</span>
                                        </dd>
                                    </div>
                                </div>

                                @if ($profile->notes)
                                    <div class="p-4 rounded-xl bg-[#F7F6F2] border border-slate-200">
                                        <dt class="text-sm font-medium text-slate-600">Catatan</dt>
                                        <dd class="mt-1 text-lg text-slate-900 leading-relaxed">{{ $profile->notes }}</dd>
                                    </div>
                                @endif
                            </dl>
                        @else
                            <p class="text-lg text-slate-700">Profil komunikasi belum diisi</p>
                        @endif
                    </section>

                    <section aria-labelledby="riwayat-kunjungan-judul"
                             class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm space-y-4">
                        <div class="flex items-center gap-2 border-b border-slate-200 pb-4">
                            <svg class="w-5 h-5 shrink-0 text-[#24553F]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect width="18" height="18" x="3" y="4" rx="2" />
                                <path d="M16 2v4" />
                                <path d="M8 2v4" />
                                <path d="M3 10h18" />
                            </svg>
                            <h2 id="riwayat-kunjungan-judul" class="text-xl font-semibold text-slate-900">Kunjungan</h2>
                        </div>

                        @forelse ($visits as $visit)
                            <a href="{{ route('pendamping.visits.show', $visit) }}"
                               class="p-4 rounded-xl bg-[#F7F6F2] border border-slate-200 hover:border-slate-400 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 focus:outline-none focus-visible:ring-[3px] focus-visible:ring-slate-900 focus-visible:ring-offset-2 focus-visible:ring-offset-white transition-colors duration-150 motion-reduce:transition-none">
                                <div>
                                    <p class="text-lg font-semibold text-slate-900">
                                        {{ $visit->department ?? 'Kunjungan umum' }}
                                    </p>
                                    @if ($visit->hospital)
                                        <p class="text-base text-slate-700">{{ $visit->hospital->name }}</p>
                                    @endif
                                    <p class="text-base text-slate-600 tabular-nums mt-0.5">
                                        {{ \Illuminate\Support\Carbon::parse($visit->scheduled_at)->format('d-m-Y H:i') }}
                                    </p>
                                </div>
                                <span class="inline-flex items-center self-start sm:self-center px-3 py-1 rounded-lg bg-white border border-slate-300 text-sm font-medium text-slate-800">
                                    {{ \App\Support\ServiceRequestOptions::visitStatusLabel($visit->status) }}
                                </span>
                            </a>
                        @empty
                            <p class="text-lg text-slate-700">Belum ada kunjungan</p>
                        @endforelse
                    </section>
                </div>

                <aside class="md:col-span-5 space-y-6">
                    <section aria-labelledby="tindakan-pasien-judul"
                             class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm space-y-4">
                        <h2 id="tindakan-pasien-judul" class="text-xl font-semibold text-slate-900">Kelola data</h2>

                        <div class="flex flex-col gap-3">
                            <a href="{{ route('pendamping.visits.create', ['patient_id' => $patient->id]) }}"
                               class="w-full inline-flex items-center justify-center gap-2.5 min-h-14 px-6 py-3.5 text-lg font-semibold text-white bg-[#24553F] rounded-xl border-2 border-[#24553F] hover:bg-[#1B4130] focus:outline-none focus-visible:ring-[3px] focus-visible:ring-slate-900 focus-visible:ring-offset-2 focus-visible:ring-offset-white transition-colors duration-150 motion-reduce:transition-none">
                                <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect width="18" height="18" x="3" y="4" rx="2" />
                                    <path d="M16 2v4" />
                                    <path d="M8 2v4" />
                                    <path d="M3 10h18" />
                                </svg>
                                <span>Tambah kunjungan</span>
                            </a>

                            <a href="{{ route('pendamping.patients.edit', $patient) }}"
                               class="w-full inline-flex items-center justify-center gap-2.5 min-h-14 px-6 py-3.5 text-lg font-semibold text-slate-900 bg-[#EFECE6] rounded-xl border-2 border-slate-800 hover:bg-slate-200 focus:outline-none focus-visible:ring-[3px] focus-visible:ring-slate-900 focus-visible:ring-offset-2 focus-visible:ring-offset-white transition-colors duration-150 motion-reduce:transition-none">
                                <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M12 20h9" />
                                    <path d="M16.5 3.5a2.121 2.121 0 1 1 3 3L7 19l-4 1 1-4Z" />
                                </svg>
                                <span>Ubah data</span>
                            </a>

                            <a href="{{ route('pendamping.patients.index') }}"
                               class="w-full inline-flex items-center justify-center gap-2.5 min-h-14 px-6 py-3.5 text-lg font-semibold text-slate-900 bg-[#EFECE6] rounded-xl border-2 border-slate-800 hover:bg-slate-200 focus:outline-none focus-visible:ring-[3px] focus-visible:ring-slate-900 focus-visible:ring-offset-2 focus-visible:ring-offset-white transition-colors duration-150 motion-reduce:transition-none">
                                <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="m15 18-6-6 6-6" />
                                </svg>
                                <span>Kembali ke daftar</span>
                            </a>
                        </div>

                        <div class="pt-4 border-t border-slate-200">
                            <form method="POST" action="{{ route('pendamping.patients.destroy', $patient) }}"
                                  onsubmit="return confirm('Hapus data pasien ini? Data tidak bisa dikembalikan.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="w-full inline-flex items-center justify-center gap-2.5 min-h-12 px-5 py-3 text-base font-semibold text-red-900 bg-white rounded-xl border-2 border-red-800 hover:bg-red-50 focus:outline-none focus-visible:ring-[3px] focus-visible:ring-slate-900 focus-visible:ring-offset-2 focus-visible:ring-offset-white transition-colors duration-150 motion-reduce:transition-none">
                                    <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M3 6h18" />
                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6" />
                                        <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                                    </svg>
                                    <span>Hapus pasien</span>
                                </button>
                            </form>
                        </div>
                    </section>
                </aside>
            </div>
        </div>
    </div>
</x-app-layout>
