<x-app-layout>
    <x-slot name="title">Ubah Jadwal Kunjungan</x-slot>

    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h1 class="text-2xl sm:text-3xl font-semibold text-slate-900 leading-tight">
                Ubah Jadwal Kunjungan
            </h1>
            <a
                href="{{ route('pendamping.kunjungan.show', $visit) }}"
                class="inline-flex items-center justify-center min-h-[48px] px-5 py-3 bg-white border-2 border-slate-700 text-slate-900 text-lg font-semibold rounded-lg hover:bg-slate-100 focus:outline-none focus-visible:ring-4 focus-visible:ring-teal-600 focus-visible:ring-offset-2 transition-colors duration-150"
            >
                Kembali ke Detail
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white border border-slate-300 rounded-xl p-6 shadow-sm">
                <form method="POST" action="{{ route('pendamping.kunjungan.update', $visit) }}">
                    @csrf
                    @method('PUT')

                    @include('pendamping.visits._form', [
                        'visit' => $visit,
                        'submitLabel' => 'Simpan Perubahan',
                        'cancelUrl' => route('pendamping.kunjungan.show', $visit),
                    ])
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
