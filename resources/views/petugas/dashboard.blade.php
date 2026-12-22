<x-app-layout>
    <x-slot name="header">
        <div class="space-y-1">
            <h1 class="text-2xl font-semibold text-slate-900">Dashboard petugas</h1>
            <p class="text-lg text-slate-700">Ringkasan kunjungan di rumah sakit Anda.</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">
            <section aria-labelledby="sapaan-petugas" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 id="sapaan-petugas" class="text-xl font-semibold text-slate-900">
                    Selamat datang, {{ auth()->user()->name }}
                </h2>
                @if ($hospital)
                    <p class="mt-2 text-lg text-slate-700">
                        Rumah sakit: <span class="font-semibold text-slate-900">{{ $hospital->name }}</span>
                    </p>
                @else
                    <p class="mt-2 text-lg text-slate-700">
                        Akun Anda belum terhubung ke rumah sakit. Hubungi admin untuk memperbarui penugasan.
                    </p>
                @endif
            </section>

            <section aria-labelledby="ringkasan-kunjungan" class="rounded-2xl border border-slate-200 border-l-4 border-l-[#24553F] bg-white p-6 shadow-sm">
                <h2 id="ringkasan-kunjungan" class="text-lg font-medium text-slate-800">Kunjungan terdaftar</h2>
                <p class="mt-4 text-5xl font-semibold leading-none tabular-nums text-slate-900">{{ $visitCount }}</p>
                <p class="mt-3 text-lg text-slate-700">
                    {{ $hospital ? 'Jumlah kunjungan untuk rumah sakit Anda.' : 'Jumlah kunjungan akan muncul setelah akun terhubung ke rumah sakit.' }}
                </p>
            </section>
        </div>
    </div>
</x-app-layout>
