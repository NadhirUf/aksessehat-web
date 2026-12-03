<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $hospital->name }}</h2>
            <a href="{{ route('hospitals.edit', $hospital) }}" class="text-sm text-indigo-700 hover:underline">Ubah data</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="p-3 rounded bg-green-100 text-green-800 text-sm">{{ session('status') }}</div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6 text-sm text-gray-800 space-y-1">
                <div><span class="font-semibold">Alamat:</span> {{ $hospital->address }}, {{ $hospital->city }}</div>
                <div><span class="font-semibold">Telepon:</span> {{ $hospital->phone ?? '-' }}</div>
                <div><span class="font-semibold">Koordinat:</span>
                    {{ $hospital->latitude && $hospital->longitude ? $hospital->latitude.', '.$hospital->longitude : '-' }}
                </div>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="font-semibold mb-4">Fasilitas</h3>

                <ul class="divide-y mb-6">
                    @forelse ($hospital->facilities as $facility)
                        <li class="py-3">
                            <form method="POST" action="{{ route('hospitals.facilities.update', [$hospital, $facility]) }}"
                                  class="flex flex-wrap items-center gap-3">
                                @csrf @method('PUT')
                                <x-text-input name="name" type="text" :value="$facility->name" class="w-64" />
                                <label class="flex items-center gap-1 text-sm">
                                    <input type="checkbox" name="is_available" value="1" @checked($facility->is_available)> Tersedia
                                </label>
                                <x-secondary-button type="submit">Simpan</x-secondary-button>
                            </form>
                            <form method="POST" action="{{ route('hospitals.facilities.destroy', [$hospital, $facility]) }}"
                                  class="mt-1" onsubmit="return confirm('Hapus fasilitas ini?')">
                                @csrf @method('DELETE')
                                <button class="text-red-600 text-sm hover:underline">Hapus</button>
                            </form>
                        </li>
                    @empty
                        <li class="py-3 text-gray-500 text-sm">Belum ada fasilitas.</li>
                    @endforelse
                </ul>

                <form method="POST" action="{{ route('hospitals.facilities.store', $hospital) }}"
                      class="flex flex-wrap items-center gap-3">
                    @csrf
                    <x-text-input name="name" type="text" placeholder="Nama fasilitas baru" class="w-64" />
                    <label class="flex items-center gap-1 text-sm">
                        <input type="checkbox" name="is_available" value="1" checked> Tersedia
                    </label>
                    <x-primary-button>Tambah</x-primary-button>
                </form>
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <a href="{{ route('hospitals.index') }}" class="text-sm text-gray-600 hover:underline">&larr; Kembali</a>
        </div>
    </div>
</x-app-layout>
