@php
    $fields = [
        'name' => ['Nama rumah sakit', 'text'],
        'address' => ['Alamat', 'text'],
        'city' => ['Kota', 'text'],
        'latitude' => ['Latitude (opsional)', 'text'],
        'longitude' => ['Longitude (opsional)', 'text'],
        'phone' => ['Telepon (opsional)', 'text'],
    ];
@endphp

@csrf
@if (isset($hospital))
    @method('PUT')
@endif

@foreach ($fields as $name => [$label, $type])
    <div class="mb-4">
        <x-input-label :for="$name" :value="$label" />
        <x-text-input :id="$name" :name="$name" :type="$type" class="mt-1 block w-full"
            :value="old($name, $hospital->{$name} ?? '')" />
        <x-input-error :messages="$errors->get($name)" class="mt-2" />
    </div>
@endforeach

<div class="flex items-center gap-3">
    <x-primary-button>Simpan</x-primary-button>
    <a href="{{ route('hospitals.index') }}" class="text-sm text-gray-600 hover:underline">Batal</a>
</div>
