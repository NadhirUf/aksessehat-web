<x-app-layout>
    <x-slot name="title">Ubah Permintaan Layanan</x-slot>

    <x-slot name="header">
        <h1 class="text-2xl sm:text-3xl font-semibold text-slate-900 leading-tight">
            Ubah Permintaan Layanan
        </h1>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <section class="bg-white border border-slate-300 rounded-xl p-6 shadow-sm">
                <form method="POST" action="{{ route('pendamping.layanan.update', $serviceRequest) }}">
                    @csrf
                    @method('PUT')

                    @include('service-requests._form', [
                        'serviceRequest' => $serviceRequest,
                        'cancelUrl' => route('pendamping.kunjungan.show', $serviceRequest->visit_id),
                    ])
                </form>
            </section>
        </div>
    </div>
</x-app-layout>
