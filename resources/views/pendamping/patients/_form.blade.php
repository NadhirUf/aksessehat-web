@php
    $profile = $patient?->communicationProfile;
    $hasOld = session()->hasOldInput();

    $name = old('name', $patient?->name);
    $birthDate = old('birth_date', $patient?->birth_date ? \Illuminate\Support\Carbon::parse($patient->birth_date)->format('Y-m-d') : null);
    $disability = $hasOld ? (array) old('disability_types', []) : (array) ($profile?->disability_types ?? []);
    $methods = $hasOld ? (array) old('preferred_methods', []) : (array) ($profile?->preferred_methods ?? []);
    $needsInterpreter = $hasOld ? old('needs_interpreter') : ($profile?->needs_interpreter ?? false);
    $needsCompanion = $hasOld ? old('needs_companion') : ($profile?->needs_companion ?? false);
    $notes = old('notes', $profile?->notes);

    $inputClass = 'block w-full min-h-14 px-4 py-3 text-lg text-slate-900 bg-white border-2 border-slate-800 rounded-xl focus:border-[#24553F] focus:outline-none focus-visible:ring-[3px] focus-visible:ring-slate-900 focus-visible:ring-offset-2 focus-visible:ring-offset-white transition-colors duration-150 motion-reduce:transition-none';
    $checkboxRowClass = 'flex items-center gap-4 min-h-14 p-4 text-lg text-slate-900 bg-white border-2 border-slate-300 rounded-xl cursor-pointer hover:border-slate-500 has-[:checked]:border-[#24553F] has-[:checked]:bg-[#24553F]/5 transition-colors duration-150 motion-reduce:transition-none';
    $checkboxClass = 'w-6 h-6 shrink-0 rounded border-2 border-slate-700 text-[#24553F] focus:outline-none focus-visible:ring-[3px] focus-visible:ring-slate-900 focus-visible:ring-offset-2 focus-visible:ring-offset-white';
@endphp

<form method="POST" action="{{ $action }}" class="space-y-6">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <section aria-labelledby="bagian-identitas" class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm space-y-6">
        <div class="border-b border-slate-200 pb-4">
            <h2 id="bagian-identitas" class="text-xl font-semibold text-slate-900">Identitas pasien</h2>
            <p class="mt-1 text-base text-slate-600">Nama lengkap dan tanggal lahir sesuai kartu identitas</p>
        </div>

        <div>
            <label for="name" class="block text-lg font-semibold text-slate-900">Nama pasien</label>
            <input id="name" name="name" type="text" value="{{ $name }}" required autocomplete="off" class="{{ $inputClass }} mt-2">
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div>
            <label for="birth_date" class="block text-lg font-semibold text-slate-900">Tanggal lahir</label>
            <input id="birth_date" name="birth_date" type="date" value="{{ $birthDate }}" required class="{{ $inputClass }} mt-2 tabular-nums">
            <x-input-error :messages="$errors->get('birth_date')" class="mt-2" />
        </div>
    </section>

    <section aria-labelledby="bagian-komunikasi" class="bg-white border border-slate-200 border-l-4 border-l-[#24553F] rounded-2xl p-6 shadow-sm space-y-6">
        <div class="border-b border-slate-200 pb-4">
            <h2 id="bagian-komunikasi" class="text-xl font-semibold text-slate-900">Profil komunikasi</h2>
            <p class="mt-1 text-base text-slate-600">Informasi ini membantu petugas rumah sakit berkomunikasi dengan tepat</p>
        </div>

        <fieldset>
            <legend class="text-lg font-semibold text-slate-900">Jenis disabilitas</legend>
            <p class="text-base text-slate-600 mt-1">Pilih satu atau lebih</p>
            <div class="mt-3 space-y-3">
                @foreach (\App\Support\CommunicationOptions::DISABILITY_TYPES as $key => $label)
                    <label class="{{ $checkboxRowClass }}">
                        <input type="checkbox" name="disability_types[]" value="{{ $key }}"
                               @checked(in_array($key, $disability, true))
                               class="{{ $checkboxClass }}">
                        <span class="font-medium">{{ $label }}</span>
                    </label>
                @endforeach
            </div>
            <x-input-error :messages="$errors->get('disability_types')" class="mt-2" />
        </fieldset>

        <fieldset>
            <legend class="text-lg font-semibold text-slate-900">Cara berkomunikasi</legend>
            <p class="text-base text-slate-600 mt-1">Pilih satu atau lebih</p>
            <div class="mt-3 space-y-3">
                @foreach (\App\Support\CommunicationOptions::PREFERRED_METHODS as $key => $label)
                    <label class="{{ $checkboxRowClass }}">
                        <input type="checkbox" name="preferred_methods[]" value="{{ $key }}"
                               @checked(in_array($key, $methods, true))
                               class="{{ $checkboxClass }}">
                        <span class="font-medium">{{ $label }}</span>
                    </label>
                @endforeach
            </div>
            <x-input-error :messages="$errors->get('preferred_methods')" class="mt-2" />
        </fieldset>

        <fieldset>
            <legend class="text-lg font-semibold text-slate-900">Kebutuhan pendampingan</legend>
            <div class="mt-3 space-y-3">
                <label class="{{ $checkboxRowClass }}">
                    <input type="checkbox" name="needs_interpreter" value="1" @checked($needsInterpreter)
                           class="{{ $checkboxClass }}">
                    <span class="font-medium">Butuh juru bahasa isyarat</span>
                </label>
                <label class="{{ $checkboxRowClass }}">
                    <input type="checkbox" name="needs_companion" value="1" @checked($needsCompanion)
                           class="{{ $checkboxClass }}">
                    <span class="font-medium">Butuh didampingi</span>
                </label>
            </div>
        </fieldset>

        <div>
            <label for="notes" class="block text-lg font-semibold text-slate-900">Catatan tambahan (opsional)</label>
            <p class="mt-1 text-base text-slate-600">Contoh: lebih nyaman membaca tulisan besar atau butuh waktu bicara pelan</p>
            <textarea id="notes" name="notes" rows="4" class="{{ $inputClass }} mt-2">{{ $notes }}</textarea>
            <x-input-error :messages="$errors->get('notes')" class="mt-2" />
        </div>
    </section>

    <div class="flex flex-col sm:flex-row gap-3 pt-2">
        <button type="submit"
                class="w-full sm:flex-1 inline-flex items-center justify-center gap-2.5 min-h-14 px-6 py-3.5 text-lg font-semibold text-white bg-[#24553F] rounded-xl border-2 border-[#24553F] hover:bg-[#1B4130] focus:outline-none focus-visible:ring-[3px] focus-visible:ring-slate-900 focus-visible:ring-offset-2 focus-visible:ring-offset-[#F7F6F2] transition-colors duration-150 motion-reduce:transition-none">
            <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M20 6 9 17l-5-5" />
            </svg>
            <span>{{ $submit }}</span>
        </button>

        <a href="{{ $cancel }}"
           class="w-full sm:w-auto inline-flex items-center justify-center min-h-14 px-6 py-3.5 text-lg font-semibold text-slate-900 bg-[#EFECE6] rounded-xl border-2 border-slate-800 hover:bg-slate-200 focus:outline-none focus-visible:ring-[3px] focus-visible:ring-slate-900 focus-visible:ring-offset-2 focus-visible:ring-offset-[#F7F6F2] transition-colors duration-150 motion-reduce:transition-none">
            Batal
        </a>
    </div>
</form>
