<x-app-layout>
    <x-slot name="title">Ubah Data Rumah Sakit</x-slot>

    <x-slot name="header">
        <h1 class="text-2xl sm:text-3xl font-semibold text-slate-900 leading-tight">
            Ubah Data Rumah Sakit
        </h1>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <section class="bg-white border border-slate-300 rounded-xl p-6 shadow-sm">
                <form method="POST" action="{{ route('admin.rumah-sakit.update', $hospital) }}">
                    @csrf
                    @method('PUT')

                    @include('admin.hospitals._form', [
                        'hospital' => $hospital,
                        'submitLabel' => 'Simpan Perubahan',
                        'cancelUrl' => route('admin.rumah-sakit.index'),
                    ])
                </form>
            </section>
        </div>
    </div>
</x-app-layout>
