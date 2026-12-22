<x-app-layout>
    <x-slot name="title">Ubah Akun {{ $meta['label'] }}</x-slot>

    <x-slot name="header">
        <h1 class="text-2xl sm:text-3xl font-semibold text-slate-900 leading-tight">
            Ubah Akun {{ $meta['label'] }}
        </h1>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <section class="bg-white border border-slate-300 rounded-xl p-6 shadow-sm">
                <form method="POST" action="{{ route($meta['routeBase'].'.update', $account) }}">
                    @csrf
                    @method('PUT')

                    @include('admin.accounts._form', [
                        'account' => $account,
                        'meta' => $meta,
                        'patients' => $patients,
                        'submitLabel' => 'Simpan Perubahan',
                        'cancelUrl' => route($meta['routeBase'].'.index'),
                    ])
                </form>
            </section>
        </div>
    </div>
</x-app-layout>
