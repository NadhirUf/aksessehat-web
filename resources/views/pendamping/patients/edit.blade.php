<x-app-layout>
    <x-slot name="title">Ubah Data Pasien</x-slot>

    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h1 class="text-2xl sm:text-3xl font-semibold text-slate-900 leading-tight">
                Ubah Data Pasien
            </h1>
            <a
                href="{{ route('pendamping.pasien.show', $patient) }}"
                class="inline-flex items-center justify-center min-h-[48px] px-5 py-3 bg-white border-2 border-slate-700 text-slate-900 text-lg font-semibold rounded-lg hover:bg-slate-100 focus:outline-none focus-visible:ring-4 focus-visible:ring-teal-600 focus-visible:ring-offset-2 transition-colors duration-150"
            >
                Kembali ke Detail
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white border border-slate-300 rounded-xl p-6 shadow-sm">
                <form method="POST" action="{{ route('pendamping.pasien.update', $patient) }}">
                    @csrf
                    @method('PUT')

                    @include('pendamping.patients._form', [
                        'patient' => $patient,
                        'submitLabel' => 'Simpan Perubahan',
                        'cancelUrl' => route('pendamping.pasien.show', $patient),
                    ])
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
