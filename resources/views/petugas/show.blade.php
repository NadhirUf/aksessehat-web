<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <h1 class="text-2xl font-semibold text-slate-900">Detail petugas</h1>
            <a href="{{ route('petugas.edit', $petugas) }}" class="inline-flex min-h-12 items-center justify-center rounded-xl border-2 border-[#24553F] px-5 text-lg font-semibold text-[#24553F]">Ubah data</a>
        </div>
    </x-slot>
    <div class="py-8">
        <div class="mx-auto max-w-3xl space-y-5 px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div role="status" class="rounded-xl border-2 border-emerald-800 bg-emerald-50 p-4 text-lg text-emerald-950">{{ session('status') }}</div>
            @endif
            <dl class="grid gap-4 rounded-2xl border border-slate-200 bg-white p-6 text-lg shadow-sm sm:grid-cols-2">
                <div><dt class="font-semibold text-slate-700">Nama</dt><dd class="mt-1">{{ $petugas->name }}</dd></div>
                <div><dt class="font-semibold text-slate-700">Email</dt><dd class="mt-1">{{ $petugas->email }}</dd></div>
                <div class="sm:col-span-2"><dt class="font-semibold text-slate-700">Rumah sakit</dt><dd class="mt-1">{{ $petugas->hospital?->name ?? 'Belum ditugaskan' }}</dd></div>
            </dl>
            <a href="{{ route('petugas.index') }}" class="inline-flex min-h-12 items-center text-lg font-semibold text-[#24553F] underline">Kembali ke daftar petugas</a>
        </div>
    </div>
</x-app-layout>
