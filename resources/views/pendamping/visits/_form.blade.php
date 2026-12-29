@php
    $selectedPatientId = (string) old('patient_id', $visit?->patient_id ?? '');
    $selectedHospitalId = (string) old('hospital_id', $visit?->hospital_id ?? '');
    $selectedGuarantor = (string) old('guarantor', $visit?->guarantor ?? 'BPJS Kesehatan');
    $scheduledValue = old('scheduled_at', $visit?->scheduled_at?->format('Y-m-d\TH:i') ?? '');

    $hospitalFacilitiesMap = $hospitals->mapWithKeys(fn ($hospital) => [
        (string) $hospital->id => $hospital->facilities->map(fn ($f) => [
            'name' => $f->name,
            'available' => (bool) $f->is_available,
        ])->values()->all(),
    ])->all();
@endphp

<div
    x-data="{
        hospitalId: @js($selectedHospitalId),
        facilitiesMap: @js($hospitalFacilitiesMap),
        selectedFacilities() {
            return this.facilitiesMap[this.hospitalId] ?? [];
        }
    }"
    class="space-y-6"
>
    @if ($patients->isEmpty())
        <x-alert-banner type="warning">
            <p class="leading-relaxed">
                Anda belum memiliki data pasien. Tambahkan pasien dulu sebelum membuat kunjungan.
            </p>
            <div class="mt-3">
                <a
                    href="{{ route('pendamping.pasien.create') }}"
                    class="inline-flex items-center justify-center min-h-[48px] px-5 py-3 bg-[#115E59] text-white text-lg font-semibold rounded-lg hover:bg-[#0F4F4B] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2 transition-colors duration-150"
                >
                    Tambah Pasien
                </a>
            </div>
        </x-alert-banner>
    @endif

    <div>
        <x-input-label for="patient_id" value="Pilih Pasien" class="font-semibold" />
        <select
            id="patient_id"
            name="patient_id"
            required
            class="mt-2 block w-full min-h-[48px] text-lg px-4 py-3 border-2 border-slate-500 rounded-lg shadow-sm text-slate-900 bg-white focus:border-[#115E59] focus:ring-2 focus:ring-[#115E59]"
        >
            <option value="">-- Pilih pasien --</option>
            @foreach ($patients as $patient)
                <option value="{{ $patient->id }}" @selected($selectedPatientId === (string) $patient->id)>
                    {{ $patient->name }}
                </option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('patient_id')" class="mt-2" />
    </div>

    <div class="space-y-3">
        <div>
            <x-input-label for="hospital_id" value="Pilih Rumah Sakit" class="font-semibold" />
            <select
                id="hospital_id"
                name="hospital_id"
                x-model="hospitalId"
                required
                class="mt-2 block w-full min-h-[48px] text-lg px-4 py-3 border-2 border-slate-500 rounded-lg shadow-sm text-slate-900 bg-white focus:border-[#115E59] focus:ring-2 focus:ring-[#115E59]"
            >
                <option value="">-- Pilih rumah sakit --</option>
                @foreach ($hospitals as $hospital)
                    <option value="{{ $hospital->id }}" @selected($selectedHospitalId === (string) $hospital->id)>
                        {{ $hospital->name }} ({{ $hospital->city }})
                    </option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('hospital_id')" class="mt-2" />
        </div>

        {{-- Info fasilitas aksesibilitas RS yang dipilih --}}
        <div
            x-show="selectedFacilities().length > 0"
            x-cloak
            class="rounded-xl border border-[#115E59] bg-teal-50 p-4 space-y-2"
        >
            <p class="text-base font-bold text-[#115E59]">
                Fasilitas Aksesibilitas di Rumah Sakit Ini:
            </p>
            <ul class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                <template x-for="(fac, idx) in selectedFacilities()" :key="idx">
                    <li class="flex items-center gap-2 text-base font-semibold" :class="fac.available ? 'text-slate-900' : 'text-slate-600'">
                        <span x-text="fac.available ? '[Tersedia]' : '[Belum]'" class="text-base font-bold" :class="fac.available ? 'text-[#115E59]' : 'text-slate-600'"></span>
                        <span x-text="fac.name"></span>
                    </li>
                </template>
            </ul>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div>
            <x-input-label for="department" value="Poli atau Layanan Tujuan" class="font-semibold" />
            <x-text-input
                id="department"
                name="department"
                type="text"
                class="mt-2 block w-full"
                :value="old('department', $visit?->department)"
                required
                placeholder="Contoh: Poli Umum, Poli THT, Klinik Kulit"
            />
            <x-input-error :messages="$errors->get('department')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="guarantor" value="Penjamin" class="font-semibold" />
            <select
                id="guarantor"
                name="guarantor"
                class="mt-2 block w-full min-h-[48px] text-lg px-4 py-3 border-2 border-slate-500 rounded-lg shadow-sm text-slate-900 bg-white focus:border-[#115E59] focus:ring-2 focus:ring-[#115E59]"
            >
                @foreach (\App\Models\Visit::GUARANTORS as $value => $label)
                    <option value="{{ $value }}" @selected($selectedGuarantor === $value)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('guarantor')" class="mt-2" />
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div>
            <x-input-label for="doctor_name" value="Dokter Tujuan (Opsional)" class="font-semibold" />
            <x-text-input
                id="doctor_name"
                name="doctor_name"
                type="text"
                class="mt-2 block w-full"
                :value="old('doctor_name', $visit?->doctor_name)"
                placeholder="Contoh: dr. Rina Kusuma, Sp.PD"
            />
            <x-input-error :messages="$errors->get('doctor_name')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="room_name" value="Ruangan Poli (Opsional)" class="font-semibold" />
            <x-text-input
                id="room_name"
                name="room_name"
                type="text"
                class="mt-2 block w-full"
                :value="old('room_name', $visit?->room_name)"
                placeholder="Contoh: Ruang Poli 2 (Lantai 1)"
            />
            <x-input-error :messages="$errors->get('room_name')" class="mt-2" />
        </div>
    </div>

    <div>
        <x-input-label for="scheduled_at" value="Jadwal Kunjungan" class="font-semibold" />
        <x-text-input
            id="scheduled_at"
            name="scheduled_at"
            type="datetime-local"
            class="mt-2 block w-full tabular-nums"
            :value="$scheduledValue"
            required
        />
        <x-input-error :messages="$errors->get('scheduled_at')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="notes" value="Catatan Singkat (Opsional)" class="font-semibold" />
        <textarea
            id="notes"
            name="notes"
            rows="3"
            class="mt-2 block w-full min-h-[108px] text-lg px-4 py-3 border-2 border-slate-500 rounded-lg shadow-sm text-slate-900 bg-white placeholder:text-slate-500 focus:border-[#115E59] focus:ring-2 focus:ring-[#115E59]"
            placeholder="Contoh: Pasien datang untuk kontrol rutin."
        >{{ old('notes', $visit?->notes) }}</textarea>
        <x-input-error :messages="$errors->get('notes')" class="mt-2" />
    </div>

    <div class="flex flex-col sm:flex-row gap-4 pt-2">
        <x-primary-button class="min-h-[52px] px-6 py-3">
            {{ $submitLabel }}
        </x-primary-button>
        <a
            href="{{ $cancelUrl }}"
            class="inline-flex items-center justify-center min-h-[52px] px-6 py-3 bg-white border-2 border-slate-700 text-slate-900 text-lg font-semibold rounded-lg hover:bg-slate-100 focus:outline-none focus-visible:ring-4 focus-visible:ring-[#115E59] focus-visible:ring-offset-2 transition-colors duration-150"
        >
            Batal
        </a>
    </div>
</div>
