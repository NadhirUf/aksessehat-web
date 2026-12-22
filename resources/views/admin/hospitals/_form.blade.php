@php
    $initialFacilities = old('facilities');

    if ($initialFacilities === null) {
        $initialFacilities = $hospital
            ? $hospital->facilities->map(fn ($facility) => [
                'name' => $facility->name,
                'is_available' => (bool) $facility->is_available,
            ])->values()->all()
            : [];
    } else {
        $initialFacilities = collect($initialFacilities)->map(fn ($facility) => [
            'name' => (string) ($facility['name'] ?? ''),
            'is_available' => (bool) ($facility['is_available'] ?? false),
        ])->values()->all();
    }

    if ($initialFacilities === []) {
        $initialFacilities = [['name' => '', 'is_available' => true]];
    }
@endphp

<div class="space-y-5">
    <div>
        <x-input-label for="name" value="Nama Rumah Sakit" class="text-base sm:text-lg font-semibold text-slate-900" />
        <x-text-input
            id="name"
            name="name"
            type="text"
            class="mt-1.5 block w-full min-h-[44px] text-base sm:text-lg py-2.5 px-3.5"
            :value="old('name', $hospital?->name)"
            required
            autofocus
            placeholder="Contoh: RS Contoh Harapan"
        />
        <x-input-error :messages="$errors->get('name')" class="mt-2" />
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <x-input-label for="address" value="Alamat" class="text-base sm:text-lg font-semibold text-slate-900" />
            <x-text-input
                id="address"
                name="address"
                type="text"
                class="mt-1.5 block w-full min-h-[44px] text-base sm:text-lg py-2.5 px-3.5"
                :value="old('address', $hospital?->address)"
                required
                placeholder="Contoh: Jl. Contoh No. 10"
            />
            <x-input-error :messages="$errors->get('address')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="city" value="Kota / Kabupaten" class="text-base sm:text-lg font-semibold text-slate-900" />
            <x-text-input
                id="city"
                name="city"
                type="text"
                class="mt-1.5 block w-full min-h-[44px] text-base sm:text-lg py-2.5 px-3.5"
                :value="old('city', $hospital?->city)"
                required
                placeholder="Contoh: Surakarta"
            />
            <x-input-error :messages="$errors->get('city')" class="mt-2" />
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
            <x-input-label for="phone" value="Nomor Telepon (Opsional)" class="text-base sm:text-lg font-semibold text-slate-900" />
            <x-text-input
                id="phone"
                name="phone"
                type="text"
                class="mt-1.5 block w-full min-h-[44px] text-base sm:text-lg py-2.5 px-3.5 tabular-nums"
                :value="old('phone', $hospital?->phone)"
                placeholder="Contoh: 0271-000001"
            />
            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="latitude" value="Latitude (Opsional)" class="text-base sm:text-lg font-semibold text-slate-900" />
            <x-text-input
                id="latitude"
                name="latitude"
                type="text"
                class="mt-1.5 block w-full min-h-[44px] text-base sm:text-lg py-2.5 px-3.5 tabular-nums"
                :value="old('latitude', $hospital?->latitude)"
                placeholder="Contoh: -7.5755000"
            />
            <x-input-error :messages="$errors->get('latitude')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="longitude" value="Longitude (Opsional)" class="text-base sm:text-lg font-semibold text-slate-900" />
            <x-text-input
                id="longitude"
                name="longitude"
                type="text"
                class="mt-1.5 block w-full min-h-[44px] text-base sm:text-lg py-2.5 px-3.5 tabular-nums"
                :value="old('longitude', $hospital?->longitude)"
                placeholder="Contoh: 110.8243000"
            />
            <x-input-error :messages="$errors->get('longitude')" class="mt-2" />
        </div>
    </div>

    <fieldset
        x-data="{
            facilities: @js($initialFacilities),
            addRow() {
                this.facilities.push({ name: '', is_available: true });
            },
            removeRow(index) {
                this.facilities.splice(index, 1);
                if (this.facilities.length === 0) {
                    this.facilities.push({ name: '', is_available: true });
                }
            }
        }"
        class="border-2 border-slate-300 rounded-xl p-4 sm:p-5 bg-slate-50/70 space-y-4"
    >
        <legend class="px-2 text-lg font-semibold text-slate-900">Fasilitas Ramah Disabilitas</legend>
        <p class="text-base text-slate-700">
            Isi nama fasilitas yang tersedia di rumah sakit. Biarkan kosong jika tidak ada.
        </p>

        <div class="space-y-3">
            <template x-for="(facility, index) in facilities" :key="index">
                <div class="p-3.5 border border-slate-300 rounded-lg bg-white space-y-3">
                    <div>
                        <label :for="'facility-name-' + index" class="block text-base font-semibold text-slate-900">
                            Nama Fasilitas
                        </label>
                        <input
                            :id="'facility-name-' + index"
                            type="text"
                            :name="'facilities[' + index + '][name]'"
                            x-model="facility.name"
                            placeholder="Contoh: Jalur landai (ramp)"
                            class="mt-1.5 block w-full min-h-[44px] text-base sm:text-lg py-2.5 px-3.5 border-2 border-slate-500 rounded-lg shadow-sm text-slate-900 bg-white placeholder:text-slate-500 focus:border-teal-700 focus:ring-2 focus:ring-teal-600"
                        >
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <label class="inline-flex items-center gap-3 min-h-[44px] cursor-pointer">
                            <input type="hidden" :name="'facilities[' + index + '][is_available]'" value="0">
                            <input
                                type="checkbox"
                                :name="'facilities[' + index + '][is_available]'"
                                value="1"
                                x-model="facility.is_available"
                                class="h-5 w-5 rounded border-2 border-slate-700 text-teal-700 focus:ring-teal-600"
                            >
                            <span class="text-base font-medium text-slate-900">Tersedia saat ini</span>
                        </label>

                        <button
                            type="button"
                            @click="removeRow(index)"
                            class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 bg-rose-700 text-white text-base font-semibold rounded-lg hover:bg-rose-800 focus:outline-none focus-visible:ring-4 focus-visible:ring-rose-500 focus-visible:ring-offset-2 transition-colors duration-150"
                        >
                            Hapus Baris
                        </button>
                    </div>
                </div>
            </template>
        </div>

        <x-input-error :messages="$errors->get('facilities')" class="mt-2" />
        <x-input-error :messages="$errors->get('facilities.*.name')" class="mt-2" />
        <x-input-error :messages="$errors->get('facilities.*.is_available')" class="mt-2" />

        <div>
            <button
                type="button"
                @click="addRow()"
                class="inline-flex items-center justify-center min-h-[44px] px-4 py-2.5 bg-white border-2 border-slate-700 text-slate-900 text-base font-semibold rounded-lg hover:bg-slate-100 focus:outline-none focus-visible:ring-4 focus-visible:ring-teal-600 focus-visible:ring-offset-2 transition-colors duration-150"
            >
                + Tambah Fasilitas
            </button>
        </div>
    </fieldset>

    <div class="flex flex-col sm:flex-row gap-3 pt-2">
        <x-primary-button class="min-h-[48px] px-6 py-3">
            {{ $submitLabel }}
        </x-primary-button>
        <a
            href="{{ $cancelUrl }}"
            class="inline-flex items-center justify-center min-h-[48px] px-6 py-3 bg-white border-2 border-slate-700 text-slate-900 text-lg font-semibold rounded-lg hover:bg-slate-100 focus:outline-none focus-visible:ring-4 focus-visible:ring-teal-600 focus-visible:ring-offset-2 transition-colors duration-150"
        >
            Batal
        </a>
    </div>
</div>
