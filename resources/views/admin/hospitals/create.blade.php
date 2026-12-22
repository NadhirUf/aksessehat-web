<x-app-layout>
    <x-slot name="title">Tambah Rumah Sakit Baru</x-slot>

    <x-slot name="header">
        <h1 class="text-2xl sm:text-3xl font-semibold text-slate-900 leading-tight">
            Tambah Rumah Sakit Baru
        </h1>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <section class="bg-white border border-slate-300 rounded-xl p-6 shadow-sm">
                <form method="POST" action="{{ route('admin.rumah-sakit.store') }}">
                    @csrf

                    @include('admin.hospitals._form', [
                        'hospital' => null,
                        'submitLabel' => 'Simpan Rumah Sakit',
                        'cancelUrl' => route('admin.rumah-sakit.index'),
                    ])
                </form>
            </section>
        </div>
    </div>
</x-app-layout>
