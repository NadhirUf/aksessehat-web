<x-app-layout>
    <x-slot name="title">Ubah Data Pasien</x-slot>

    <x-slot name="header">
        <div class="flex flex-col gap-2">
            <a href="{{ route('pendamping.patients.show', $patient) }}"
               class="inline-flex items-center gap-2 self-start min-h-12 px-3 -ms-3 rounded-lg text-base font-medium text-[#24553F] hover:bg-slate-100 focus:outline-none focus-visible:ring-[3px] focus-visible:ring-slate-900 focus-visible:ring-offset-2 focus-visible:ring-offset-white transition-colors duration-150 motion-reduce:transition-none">
                <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m15 18-6-6 6-6" />
                </svg>
                <span>Kembali ke detail pasien</span>
            </a>
            <h1 class="text-2xl sm:text-3xl font-semibold text-slate-900 leading-tight">Ubah data pasien</h1>
            <p class="text-base text-slate-700">{{ $patient->name }}</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl">
                @include('pendamping.patients._form', [
                    'patient' => $patient,
                    'action' => route('pendamping.patients.update', $patient),
                    'method' => 'PUT',
                    'submit' => 'Simpan perubahan',
                    'cancel' => route('pendamping.patients.show', $patient),
                ])
            </div>
        </div>
    </div>
</x-app-layout>
