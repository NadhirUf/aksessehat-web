<x-app-layout>
    <x-slot name="title">Daftar Frasa Cepat</x-slot>

    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h1 class="text-2xl sm:text-3xl font-semibold text-slate-900 leading-tight">
                Daftar Frasa Cepat
            </h1>
            <a
                href="{{ route('admin.frasa.create') }}"
                class="inline-flex items-center justify-center min-h-[48px] px-5 py-3 bg-teal-700 text-white text-base sm:text-lg font-semibold rounded-lg hover:bg-teal-800 focus:outline-none focus-visible:ring-4 focus-visible:ring-teal-600 focus-visible:ring-offset-2 transition-colors duration-150"
            >
                + Tambah Frasa Cepat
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

            @if ($phrases->isEmpty())
                <section class="bg-white border border-slate-300 rounded-xl p-6 text-center shadow-sm space-y-4">
                    <p class="text-xl font-semibold text-slate-900">
                        Belum ada frasa cepat.
                    </p>
                    <div>
                        <a
                            href="{{ route('admin.frasa.create') }}"
                            class="inline-flex items-center justify-center min-h-[48px] px-6 py-3 bg-teal-700 text-white text-lg font-semibold rounded-lg hover:bg-teal-800 focus:outline-none focus-visible:ring-4 focus-visible:ring-teal-600 focus-visible:ring-offset-2 transition-colors duration-150"
                        >
                            + Tambah Frasa Pertama
                        </a>
                    </div>
                </section>
            @else
                <section class="bg-white border border-slate-300 rounded-xl shadow-sm overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-300 text-left">
                            <thead class="bg-slate-100">
                                <tr>
                                    <th scope="col" class="px-4 py-3.5 text-base font-semibold text-slate-900">Kategori</th>
                                    <th scope="col" class="px-4 py-3.5 text-base font-semibold text-slate-900">Teks Frasa</th>
                                    <th scope="col" class="px-4 py-3.5 text-base font-semibold text-slate-900">Status</th>
                                    <th scope="col" class="px-4 py-3.5 text-base font-semibold text-slate-900 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200 bg-white">
                                @foreach ($phrases as $phrase)
                                    <tr class="align-middle hover:bg-slate-50">
                                        <td class="px-4 py-4 whitespace-nowrap">
                                            <span class="inline-flex items-center px-3 py-1 rounded-lg bg-slate-100 border border-slate-400 text-base font-semibold text-slate-900">
                                                {{ \App\Models\PhraseTemplate::CATEGORIES[$phrase->category] ?? ucfirst($phrase->category) }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-4 text-lg font-medium text-slate-900 min-w-[260px]">
                                            {{ $phrase->text }}
                                        </td>
                                        <td class="px-4 py-4 whitespace-nowrap">
                                            <span class="inline-flex items-center px-3 py-1 rounded-lg border-2 text-base font-semibold {{ $phrase->is_active ? 'bg-emerald-50 border-emerald-700 text-emerald-950' : 'bg-slate-100 border-slate-600 text-slate-900' }}">
                                                {{ $phrase->is_active ? 'Aktif' : 'Nonaktif' }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-4 whitespace-nowrap">
                                            <div class="flex items-center justify-end gap-2">
                                                <a
                                                    href="{{ route('admin.frasa.edit', $phrase) }}"
                                                    class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 bg-white border-2 border-slate-700 text-slate-900 text-base font-semibold rounded-lg hover:bg-slate-100 focus:outline-none focus-visible:ring-4 focus-visible:ring-teal-600 focus-visible:ring-offset-2 transition-colors duration-150"
                                                >
                                                    Ubah Frasa
                                                </a>
                                                <form method="POST" action="{{ route('admin.frasa.destroy', $phrase) }}"
                                                      onsubmit="return confirm('Yakin ingin menghapus frasa cepat ini?');">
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
