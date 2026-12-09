<x-app-layout>
    <x-slot name="title">Daftar Rumah Sakit</x-slot>

    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h1 class="text-2xl sm:text-3xl font-semibold text-slate-900 leading-tight">
                Daftar Rumah Sakit
            </h1>
            <a
                href="{{ route('admin.rumah-sakit.create') }}"
                class="inline-flex items-center justify-center min-h-[48px] px-5 py-3 bg-teal-700 text-white text-base sm:text-lg font-semibold rounded-lg hover:bg-teal-800 focus:outline-none focus-visible:ring-4 focus-visible:ring-teal-600 focus-visible:ring-offset-2 transition-colors duration-150"
            >
                + Tambah Rumah Sakit
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <x-alert-banner type="status" :message="session('status')" />
            @endif

            @if (session('error'))
                <x-alert-banner type="error" :message="session('error')" />
            @endif

            @if ($hospitals->isEmpty())
                <section class="bg-white border border-slate-300 rounded-xl p-6 text-center shadow-sm space-y-4">
                    <p class="text-xl font-semibold text-slate-900">
                        Belum ada data rumah sakit.
                    </p>
                    <div>
                        <a
                            href="{{ route('admin.rumah-sakit.create') }}"
                            class="inline-flex items-center justify-center min-h-[48px] px-6 py-3 bg-teal-700 text-white text-lg font-semibold rounded-lg hover:bg-teal-800 focus:outline-none focus-visible:ring-4 focus-visible:ring-teal-600 focus-visible:ring-offset-2 transition-colors duration-150"
                        >
                            + Tambah Rumah Sakit Pertama
                        </a>
                    </div>
                </section>
            @else
                <section class="bg-white border border-slate-300 rounded-xl shadow-sm overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-300 text-left">
                            <thead class="bg-slate-100">
                                <tr>
                                    <th scope="col" class="px-4 py-3.5 text-base font-semibold text-slate-900">Rumah Sakit</th>
                                    <th scope="col" class="px-4 py-3.5 text-base font-semibold text-slate-900">Fasilitas Ramah Disabilitas</th>
                                    <th scope="col" class="px-4 py-3.5 text-base font-semibold text-slate-900 whitespace-nowrap">Petugas & Kunjungan</th>
                                    <th scope="col" class="px-4 py-3.5 text-base font-semibold text-slate-900 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200 bg-white">
                                @foreach ($hospitals as $hospital)
                                    <tr class="align-top hover:bg-slate-50">
                                        <td class="px-4 py-4 space-y-1 min-w-[220px]">
                                            <p class="text-lg font-semibold text-slate-900">{{ $hospital->name }}</p>
                                            <p class="text-base text-slate-800">{{ $hospital->address }}, {{ $hospital->city }}</p>
                                            @if ($hospital->phone)
                                                <p class="text-base text-slate-700 tabular-nums">Telepon: {{ $hospital->phone }}</p>
                                            @endif
                                        </td>
                                        <td class="px-4 py-4 min-w-[240px]">
                                            @if ($hospital->facilities->isEmpty())
                                                <p class="text-base text-slate-700">Belum ada fasilitas tercatat.</p>
                                            @else
                                                <ul class="space-y-1 text-base text-slate-900 list-disc list-inside">
                                                    @foreach ($hospital->facilities as $facility)
                                                        <li>
                                                            {{ $facility->name }} —
                                                            <span class="font-semibold">
                                                                {{ $facility->is_available ? 'Tersedia' : 'Tidak tersedia' }}
                                                            </span>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            @endif
                                        </td>
                                        <td class="px-4 py-4 text-base text-slate-900 tabular-nums whitespace-nowrap">
                                            <p><span class="font-semibold">Petugas:</span> {{ $hospital->staff_count }}</p>
                                            <p><span class="font-semibold">Kunjungan:</span> {{ $hospital->visits_count }}</p>
                                        </td>
                                        <td class="px-4 py-4 whitespace-nowrap">
                                            <div class="flex items-center justify-end gap-2">
                                                <a
                                                    href="{{ route('admin.rumah-sakit.edit', $hospital) }}"
                                                    class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 bg-white border-2 border-slate-700 text-slate-900 text-base font-semibold rounded-lg hover:bg-slate-100 focus:outline-none focus-visible:ring-4 focus-visible:ring-teal-600 focus-visible:ring-offset-2 transition-colors duration-150"
                                                >
                                                    Ubah Data
                                                </a>
                                                <form method="POST" action="{{ route('admin.rumah-sakit.destroy', $hospital) }}"
                                                      onsubmit="return confirm('Yakin ingin menghapus rumah sakit ini?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <x-danger-button class="min-h-[44px] px-4 py-2 text-base">
                                                        Hapus
                                                    </x-danger-button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>
            @endif
        </div>
    </div>
</x-app-layout>
