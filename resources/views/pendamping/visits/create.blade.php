@php
    $selectedPatientValue = (string) old('patient_id', $selectedPatientId ?? '');
    $selectedHospitalValue = (string) old('hospital_id', '');
    $selectedServices = (array) old('service_requests', []);

    $hospitalMap = $hospitals->mapWithKeys(fn ($hospital) => [
        (string) $hospital->id => [
            'name' => $hospital->name,
            'city' => $hospital->city,
            'address' => $hospital->address,
            'phone' => $hospital->phone,
            'facilities' => $hospital->facilities->pluck('name')->values()->all(),
        ],
    ]);

    $inputClass = 'block w-full min-h-14 px-4 py-3 text-lg text-slate-900 bg-white border-2 border-slate-800 rounded-xl focus:border-[#24553F] focus:outline-none focus-visible:ring-[3px] focus-visible:ring-slate-900 focus-visible:ring-offset-2 focus-visible:ring-offset-white transition-colors duration-150 motion-reduce:transition-none';
    $checkboxRowClass = 'flex items-center gap-4 min-h-14 p-4 text-lg text-slate-900 bg-white border-2 border-slate-300 rounded-xl cursor-pointer hover:border-slate-500 has-[:checked]:border-[#24553F] has-[:checked]:bg-[#24553F]/5 transition-colors duration-150 motion-reduce:transition-none';
    $checkboxClass = 'w-6 h-6 shrink-0 rounded border-2 border-slate-700 text-[#24553F] focus:outline-none focus-visible:ring-[3px] focus-visible:ring-slate-900 focus-visible:ring-offset-2 focus-visible:ring-offset-white';
@endphp

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2">
            <a href="{{ route('pendamping.visits.index') }}"
               class="inline-flex items-center gap-2 self-start min-h-12 px-3 -ms-3 rounded-lg text-base font-medium text-[#24553F] hover:bg-slate-100 focus:outline-none focus-visible:ring-[3px] focus-visible:ring-slate-900 focus-visible:ring-offset-2 focus-visible:ring-offset-white transition-colors duration-150 motion-reduce:transition-none">
                <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="m15 18-6-6 6-6" />
                </svg>
                <span>Kembali ke daftar kunjungan</span>
            </a>
            <h1 class="text-2xl sm:text-3xl font-semibold text-slate-900 leading-tight">Tambah kunjungan</h1>
            <p class="text-base text-slate-700">Pilih pasien, rumah sakit tujuan, waktu kunjungan, dan kebutuhan layanan</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl">
                @if ($patients->isEmpty())
                    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm space-y-4">
                        <p class="text-xl font-semibold text-slate-900">Belum ada pasien yang terhubung</p>
                        <p class="text-base text-slate-700">Tambahkan data pasien terlebih dahulu sebelum membuat jadwal kunjungan</p>
                        <a href="{{ route('pendamping.patients.create') }}"
                           class="inline-flex items-center justify-center gap-2 min-h-12 px-5 py-3 text-lg font-semibold text-white bg-[#24553F] rounded-xl border-2 border-[#24553F] hover:bg-[#1B4130] focus:outline-none focus-visible:ring-[3px] focus-visible:ring-slate-900 focus-visible:ring-offset-2 focus-visible:ring-offset-white transition-colors duration-150 motion-reduce:transition-none">
                            <span>Tambah pasien baru</span>
                        </a>
                    </div>
                @else
                    <form method="POST"
                          action="{{ route('pendamping.visits.store') }}"
                          class="space-y-6"
                          x-data="{
                              hospitalId: @js($selectedHospitalValue),
                              hospitals: @js($hospitalMap),
                              get selectedHospital() {
                                  return this.hospitalId && this.hospitals[this.hospitalId] ? this.hospitals[this.hospitalId] : null;
                              }
                          }">
                        @csrf

                        <section aria-labelledby="bagian-pasien-rs" class="bg-white border border-slate-200 border-l-4 border-l-[#24553F] rounded-2xl p-6 shadow-sm space-y-6">
                            <div class="border-b border-slate-200 pb-4">
                                <h2 id="bagian-pasien-rs" class="text-xl font-semibold text-slate-900">Pasien dan rumah sakit</h2>
                                <p class="mt-1 text-base text-slate-600">Pilih pasien yang didampingi dan rumah sakit tujuan</p>
                            </div>

                            <div>
                                <label for="patient_id" class="block text-lg font-semibold text-slate-900">Pasien</label>
                                <select id="patient_id" name="patient_id" required class="{{ $inputClass }} mt-2">
                                    <option value="">Pilih pasien</option>
                                    @foreach ($patients as $patient)
                                        <option value="{{ $patient->id }}" @selected($selectedPatientValue === (string) $patient->id)>
                                            {{ $patient->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('patient_id')" class="mt-2" />
                            </div>

                            <div>
                                <label for="hospital_id" class="block text-lg font-semibold text-slate-900">Rumah sakit tujuan</label>
                                <select id="hospital_id" name="hospital_id" required x-model="hospitalId" class="{{ $inputClass }} mt-2">
                                    <option value="">Pilih rumah sakit</option>
                                    @foreach ($hospitals as $hospital)
                                        <option value="{{ $hospital->id }}" @selected($selectedHospitalValue === (string) $hospital->id)>
                                            {{ $hospital->name }} ({{ $hospital->city }})
                                        </option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('hospital_id')" class="mt-2" />
                            </div>

                            <div x-show="selectedHospital"
                                 style="display: none;"
                                 class="p-4 sm:p-5 rounded-xl bg-[#F7F6F2] border border-slate-300 space-y-3">
                                <div class="flex flex-col gap-1">
                                    <p class="text-base font-semibold text-slate-900" x-text="selectedHospital ? selectedHospital.name + ' — ' + selectedHospital.city : ''"></p>
                                    <p class="text-base text-slate-700" x-text="selectedHospital ? selectedHospital.address : ''"></p>
                                    <p class="text-sm text-slate-600 tabular-nums" x-show="selectedHospital && selectedHospital.phone">
                                        Telepon: <span x-text="selectedHospital ? selectedHospital.phone : ''"></span>
                                    </p>
                                </div>

                                <div class="pt-3 border-t border-slate-200 space-y-2">
                                    <p class="text-base font-semibold text-slate-900">Fasilitas ramah disabilitas yang tersedia</p>

                                    <template x-if="selectedHospital && selectedHospital.facilities.length > 0">
                                        <ul class="space-y-2">
                                            <template x-for="facility in selectedHospital.facilities" :key="facility">
                                                <li class="flex items-start gap-2.5 text-base text-slate-800">
                                                    <svg class="w-5 h-5 shrink-0 mt-0.5 text-[#24553F]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                        <path d="M20 6 9 17l-5-5" />
                                                    </svg>
                                                    <span x-text="facility"></span>
                                                </li>
                                            </template>
                                        </ul>
                                    </template>

                                    <template x-if="selectedHospital && selectedHospital.facilities.length === 0">
                                        <p class="text-base text-slate-700">Belum ada fasilitas ramah disabilitas yang tercatat tersedia</p>
                                    </template>
                                </div>
                            </div>
                        </section>

                        <section aria-labelledby="bagian-jadwal" class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm space-y-6">
                            <div class="border-b border-slate-200 pb-4">
                                <h2 id="bagian-jadwal" class="text-xl font-semibold text-slate-900">Poli dan waktu kunjungan</h2>
                                <p class="mt-1 text-base text-slate-600">Waktu kunjungan tidak boleh di masa lalu</p>
                            </div>

                            <div>
                                <label for="department" class="block text-lg font-semibold text-slate-900">Poli atau unit tujuan</label>
                                <p class="mt-1 text-base text-slate-600">Contoh: Poli Umum, Poli THT, atau IGD</p>
                                <input id="department" name="department" type="text" value="{{ old('department') }}" required autocomplete="off" class="{{ $inputClass }} mt-2">
                                <x-input-error :messages="$errors->get('department')" class="mt-2" />
                            </div>

                            <div>
                                <label for="scheduled_at" class="block text-lg font-semibold text-slate-900">Tanggal dan jam kunjungan</label>
                                <input id="scheduled_at"
                                       name="scheduled_at"
                                       type="datetime-local"
                                       value="{{ old('scheduled_at') }}"
                                       min="{{ now()->format('Y-m-d\TH:i') }}"
                                       required
                                       class="{{ $inputClass }} mt-2 tabular-nums">
                                <x-input-error :messages="$errors->get('scheduled_at')" class="mt-2" />
                            </div>
                        </section>

                        <section aria-labelledby="bagian-layanan" class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm space-y-6">
                            <div class="border-b border-slate-200 pb-4">
                                <h2 id="bagian-layanan" class="text-xl font-semibold text-slate-900">Kebutuhan layanan tambahan</h2>
                                <p class="mt-1 text-base text-slate-600">Pilih layanan yang perlu disiapkan petugas rumah sakit</p>
                            </div>

                            <fieldset>
                                <legend class="text-lg font-semibold text-slate-900">Pilihan layanan (opsional)</legend>
                                <div class="mt-3 space-y-3">
                                    @foreach (\App\Support\ServiceRequestOptions::TYPES as $key => $label)
                                        <label class="{{ $checkboxRowClass }}">
                                            <input type="checkbox" name="service_requests[]" value="{{ $key }}"
                                                   @checked(in_array($key, $selectedServices, true))
                                                   class="{{ $checkboxClass }}">
                                            <span class="font-medium">{{ $label }}</span>
                                        </label>
                                    @endforeach
                                </div>
                                <x-input-error :messages="$errors->get('service_requests')" class="mt-2" />
                                <x-input-error :messages="$errors->get('service_requests.*')" class="mt-2" />
                            </fieldset>

                            <div>
                                <label for="notes" class="block text-lg font-semibold text-slate-900">Catatan untuk petugas (opsional)</label>
                                <p class="mt-1 text-base text-slate-600">Contoh: pasien memakai bahasa isyarat BISINDO atau butuh loket tenang</p>
                                <textarea id="notes" name="notes" rows="3" class="{{ $inputClass }} mt-2">{{ old('notes') }}</textarea>
                                <x-input-error :messages="$errors->get('notes')" class="mt-2" />
                            </div>
                        </section>

                        <div class="flex flex-col sm:flex-row gap-3 pt-2">
                            <button type="submit"
                                    class="w-full sm:flex-1 inline-flex items-center justify-center gap-2.5 min-h-14 px-6 py-3.5 text-lg font-semibold text-white bg-[#24553F] rounded-xl border-2 border-[#24553F] hover:bg-[#1B4130] focus:outline-none focus-visible:ring-[3px] focus-visible:ring-slate-900 focus-visible:ring-offset-2 focus-visible:ring-offset-[#F7F6F2] transition-colors duration-150 motion-reduce:transition-none">
                                <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M20 6 9 17l-5-5" />
                                </svg>
                                <span>Simpan kunjungan</span>
                            </button>

                            <a href="{{ route('pendamping.visits.index') }}"
                               class="w-full sm:w-auto inline-flex items-center justify-center min-h-14 px-6 py-3.5 text-lg font-semibold text-slate-900 bg-[#EFECE6] rounded-xl border-2 border-slate-800 hover:bg-slate-200 focus:outline-none focus-visible:ring-[3px] focus-visible:ring-slate-900 focus-visible:ring-offset-2 focus-visible:ring-offset-[#F7F6F2] transition-colors duration-150 motion-reduce:transition-none">
                                Batal
                            </a>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
