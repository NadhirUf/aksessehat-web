<x-app-layout>
    <x-slot name="title">Tambah Akun Petugas Baru</x-slot>

    <x-slot name="header">
        <h1 class="text-2xl sm:text-3xl font-semibold text-slate-900 leading-tight">
            Tambah Akun Petugas Baru
        </h1>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <section class="bg-white border border-slate-300 rounded-xl p-6 shadow-sm">
                @if ($hospitals->isEmpty())
                    <div class="space-y-4">
                        <x-alert-banner
                            type="warning"
                            message="Belum ada rumah sakit. Tambah rumah sakit dulu sebelum membuat akun petugas."
                        />
                        <a
                            href="{{ route('admin.rumah-sakit.create') }}"
                            class="inline-flex items-center justify-center min-h-[48px] px-6 py-3 bg-teal-700 text-white text-lg font-semibold rounded-lg hover:bg-teal-800 focus:outline-none focus-visible:ring-4 focus-visible:ring-teal-600 focus-visible:ring-offset-2 transition-colors duration-150"
                        >
                            + Tambah Rumah Sakit
                        </a>
                    </div>
                @else
                    <form method="POST" action="{{ route('admin.petugas.store') }}">
                        @csrf

                        @include('admin.staff._form', [
                            'staff' => null,
                            'hospitals' => $hospitals,
                            'submitLabel' => 'Simpan Akun Petugas',
                            'cancelUrl' => route('admin.petugas.index'),
                        ])
                    </form>
                @endif
            </section>
        </div>
    </div>
</x-app-layout>
