<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Rumah Sakit</h2>
            <a href="{{ route('hospitals.create') }}"
               class="inline-flex items-center px-4 py-2 bg-gray-800 rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                Tambah
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-4 p-3 rounded bg-green-100 text-green-800 text-sm">{{ session('status') }}</div>
            @endif
            @if (session('error'))
                <div class="mb-4 p-3 rounded bg-red-100 text-red-800 text-sm">{{ session('error') }}</div>
            @endif

            <form method="GET" class="mb-4 flex gap-2">
                <x-text-input name="q" type="text" placeholder="Cari nama atau kota" :value="request('q')" class="w-64" />
                <x-secondary-button type="submit">Cari</x-secondary-button>
            </form>

            <div class="bg-white shadow-sm sm:rounded-lg overflow-x-auto">
                <table class="min-w-full text-sm text-left">
                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Nama</th>
                            <th class="px-4 py-3">Kota</th>
                            <th class="px-4 py-3">Telepon</th>
                            <th class="px-4 py-3">Fasilitas</th>
                            <th class="px-4 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse ($hospitals as $hospital)
                            <tr>
                                <td class="px-4 py-3 font-medium">
                                    <a href="{{ route('hospitals.show', $hospital) }}" class="text-indigo-700 hover:underline">{{ $hospital->name }}</a>
                                </td>
                                <td class="px-4 py-3">{{ $hospital->city }}</td>
                                <td class="px-4 py-3">{{ $hospital->phone ?? '-' }}</td>
                                <td class="px-4 py-3">{{ $hospital->facilities_count }}</td>
                                <td class="px-4 py-3 flex gap-3">
                                    <a href="{{ route('hospitals.edit', $hospital) }}" class="text-indigo-700 hover:underline">Ubah</a>
                                    <form method="POST" action="{{ route('hospitals.destroy', $hospital) }}"
                                          onsubmit="return confirm('Hapus rumah sakit ini?')">
                                        @csrf @method('DELETE')
                                        <button class="text-red-600 hover:underline">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">Belum ada data.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $hospitals->links() }}</div>
        </div>
    </div>
</x-app-layout>
