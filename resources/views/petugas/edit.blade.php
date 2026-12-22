<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-semibold text-slate-900">Ubah data petugas</h1>
    </x-slot>
    <div class="py-8">
        <div class="mx-auto max-w-2xl px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('petugas.update', $petugas) }}" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                @include('petugas._form')
            </form>
        </div>
    </div>
</x-app-layout>
