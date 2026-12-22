<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-slate-900">Data petugas</h1>
                <p class="text-lg text-slate-700">Kelola akun petugas dan rumah sakit penugasannya.</p>
            </div>
            <a href="{{ route('petugas.create') }}" class="inline-flex min-h-12 items-center justify-center rounded-xl border-2 border-[#24553F] bg-[#24553F] px-5 text-lg font-semibold text-white hover:bg-[#1B4130]">Tambah petugas</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-6xl space-y-5 px-4 sm:px-6 lg:px-8">
            @if (session('status'))
                <div role="status" class="rounded-xl border-2 border-emerald-800 bg-emerald-50 p-4 text-lg text-emerald-950">{{ session('status') }}</div>
            @endif
            @if (session('error'))
                <div role="alert" class="rounded-xl border-2 border-red-800 bg-red-50 p-4 text-lg text-red-950">{{ session('error') }}</div>
            @endif

            <form method="GET" action="{{ route('petugas.index') }}" class="flex flex-col gap-3 sm:flex-row">
                <label for="q" class="sr-only">Cari nama, email, atau rumah sakit</label>
                <x-text-input id="q" name="q" type="search" placeholder="Cari nama, email, atau rumah sakit" :value="request('q')" class="min-h-12 w-full text-lg" />
                <x-primary-button class="min-h-12 justify-center text-lg">Cari</x-primary-button>
            </form>

            <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
                <table class="min-w-full text-left text-lg">
                    <thead class="bg-slate-100 text-slate-900">
                        <tr>
                            <th scope="col" class="px-5 py-4">Nama</th>
                            <th scope="col" class="px-5 py-4">Email</th>
                            <th scope="col" class="px-5 py-4">Rumah sakit</th>
                            <th scope="col" class="px-5 py-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse ($petugas as $petugasItem)
                            <tr>
                                <td class="px-5 py-4 font-semibold">{{ $petugasItem->name }}</td>
                                <td class="px-5 py-4">{{ $petugasItem->email }}</td>
                                <td class="px-5 py-4">{{ $petugasItem->hospital?->name ?? 'Belum ditugaskan' }}</td>
                                <td class="px-5 py-4">
                                    <div class="flex flex-wrap gap-3">
                                        <a class="font-semibold text-[#24553F] underline" href="{{ route('petugas.show', $petugasItem) }}">Detail</a>
                                        <a class="font-semibold text-[#24553F] underline" href="{{ route('petugas.edit', $petugasItem) }}">Ubah</a>
                                        <form method="POST" action="{{ route('petugas.destroy', $petugasItem) }}" onsubmit="return confirm('Hapus akun petugas ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="min-h-12 font-semibold text-red-800 underline">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-5 py-8 text-center text-slate-700">Belum ada akun petugas.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($petugas->hasPages())
                {{ $petugas->links() }}
            @endif
        </div>
    </div>
</x-app-layout>
