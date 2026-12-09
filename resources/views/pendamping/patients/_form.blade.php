@php
    $profile = $patient?->communicationProfile;
    $selectedDisabilities = old('disability_types', $profile?->disability_types ?? []);
    $selectedMethods = old('preferred_methods', $profile?->preferred_methods ?? []);
    $needsInterpreter = old('needs_interpreter', $profile ? ($profile->needs_interpreter ? '1' : '0') : '0');
    $needsCompanion = old('needs_companion', $profile ? ($profile->needs_companion ? '1' : '0') : '0');
@endphp

<div class="space-y-6">
    <div>
        <x-input-label for="name" value="Nama Lengkap Pasien" class="font-semibold" />
        <x-text-input
            id="name"
            name="name"
            type="text"
            class="mt-2 block w-full"
            :value="old('name', $patient?->name)"
            required
            autofocus
            placeholder="Contoh: Budi Santoso"
        />
        <x-input-error :messages="$errors->get('name')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="birth_date" value="Tanggal Lahir (Opsional)" class="font-semibold" />
        <x-text-input
            id="birth_date"
            name="birth_date"
            type="date"
            class="mt-2 block w-full tabular-nums"
            :value="old('birth_date', $patient?->birth_date?->format('Y-m-d'))"
        />
        <x-input-error :messages="$errors->get('birth_date')" class="mt-2" />
    </div>

    <fieldset class="border-2 border-slate-400 rounded-xl p-4 sm:p-5 space-y-3">
        <legend class="px-2 text-lg font-semibold text-slate-900">Jenis Disabilitas (Pilih satu atau lebih)</legend>
        <div class="grid grid-cols-1 gap-3">
            @foreach (\App\Models\CommunicationProfile::DISABILITY_TYPES as $value => $label)
                <label class="flex items-center gap-3 min-h-[52px] p-3.5 border-2 border-slate-300 rounded-lg bg-white hover:bg-slate-50 has-[:checked]:border-teal-700 has-[:checked]:bg-teal-50/70 cursor-pointer transition-colors duration-150">
                    <input
                        type="checkbox"
                        name="disability_types[]"
                        value="{{ $value }}"
                        @checked(in_array($value, $selectedDisabilities, true))
                        class="h-6 w-6 rounded border-2 border-slate-700 text-teal-700 focus:ring-teal-600 shrink-0"
                    >
                    <span class="text-lg font-medium text-slate-900">{{ $label }}</span>
                </label>
            @endforeach
        </div>
        <x-input-error :messages="$errors->get('disability_types')" class="mt-2" />
        <x-input-error :messages="$errors->get('disability_types.*')" class="mt-2" />
    </fieldset>

    <fieldset class="border-2 border-slate-400 rounded-xl p-4 sm:p-5 space-y-3">
        <legend class="px-2 text-lg font-semibold text-slate-900">Cara Komunikasi (Pilih satu atau lebih)</legend>
        <div class="grid grid-cols-1 gap-3">
            @foreach (\App\Models\CommunicationProfile::PREFERRED_METHODS as $value => $label)
                <label class="flex items-center gap-3 min-h-[52px] p-3.5 border-2 border-slate-300 rounded-lg bg-white hover:bg-slate-50 has-[:checked]:border-teal-700 has-[:checked]:bg-teal-50/70 cursor-pointer transition-colors duration-150">
                    <input
                        type="checkbox"
                        name="preferred_methods[]"
                        value="{{ $value }}"
                        @checked(in_array($value, $selectedMethods, true))
                        class="h-6 w-6 rounded border-2 border-slate-700 text-teal-700 focus:ring-teal-600 shrink-0"
                    >
                    <span class="text-lg font-medium text-slate-900">{{ $label }}</span>
                </label>
            @endforeach
        </div>
        <x-input-error :messages="$errors->get('preferred_methods')" class="mt-2" />
        <x-input-error :messages="$errors->get('preferred_methods.*')" class="mt-2" />
    </fieldset>

    <fieldset class="border-2 border-slate-400 rounded-xl p-4 sm:p-5 space-y-3">
        <legend class="px-2 text-lg font-semibold text-slate-900">Perlu Juru Bahasa Isyarat?</legend>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <label class="flex items-center gap-3 min-h-[52px] p-3.5 border-2 border-slate-300 rounded-lg bg-white hover:bg-slate-50 has-[:checked]:border-teal-700 has-[:checked]:bg-teal-50/70 cursor-pointer transition-colors duration-150">
                <input
                    type="radio"
                    name="needs_interpreter"
                    value="1"
                    @checked((string) $needsInterpreter === '1')
                    class="h-6 w-6 border-2 border-slate-700 text-teal-700 focus:ring-teal-600 shrink-0"
                >
                <span class="text-lg font-medium text-slate-900">Ya, perlu juru bahasa</span>
            </label>
            <label class="flex items-center gap-3 min-h-[52px] p-3.5 border-2 border-slate-300 rounded-lg bg-white hover:bg-slate-50 has-[:checked]:border-teal-700 has-[:checked]:bg-teal-50/70 cursor-pointer transition-colors duration-150">
                <input
                    type="radio"
                    name="needs_interpreter"
                    value="0"
                    @checked((string) $needsInterpreter === '0')
                    class="h-6 w-6 border-2 border-slate-700 text-teal-700 focus:ring-teal-600 shrink-0"
                >
                <span class="text-lg font-medium text-slate-900">Tidak perlu</span>
            </label>
        </div>
        <x-input-error :messages="$errors->get('needs_interpreter')" class="mt-2" />
    </fieldset>

    <fieldset class="border-2 border-slate-400 rounded-xl p-4 sm:p-5 space-y-3">
        <legend class="px-2 text-lg font-semibold text-slate-900">Perlu Pendamping Saat Layanan?</legend>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <label class="flex items-center gap-3 min-h-[52px] p-3.5 border-2 border-slate-300 rounded-lg bg-white hover:bg-slate-50 has-[:checked]:border-teal-700 has-[:checked]:bg-teal-50/70 cursor-pointer transition-colors duration-150">
                <input
                    type="radio"
                    name="needs_companion"
                    value="1"
                    @checked((string) $needsCompanion === '1')
                    class="h-6 w-6 border-2 border-slate-700 text-teal-700 focus:ring-teal-600 shrink-0"
                >
                <span class="text-lg font-medium text-slate-900">Ya, perlu pendamping</span>
            </label>
            <label class="flex items-center gap-3 min-h-[52px] p-3.5 border-2 border-slate-300 rounded-lg bg-white hover:bg-slate-50 has-[:checked]:border-teal-700 has-[:checked]:bg-teal-50/70 cursor-pointer transition-colors duration-150">
                <input
                    type="radio"
                    name="needs_companion"
                    value="0"
                    @checked((string) $needsCompanion === '0')
                    class="h-6 w-6 border-2 border-slate-700 text-teal-700 focus:ring-teal-600 shrink-0"
                >
                <span class="text-lg font-medium text-slate-900">Tidak perlu</span>
            </label>
        </div>
        <x-input-error :messages="$errors->get('needs_companion')" class="mt-2" />
    </fieldset>

    <div>
        <x-input-label for="notes" value="Catatan Komunikasi (Opsional)" class="font-semibold" />
        <textarea
            id="notes"
            name="notes"
            rows="4"
            class="mt-2 block w-full min-h-[120px] text-lg px-4 py-3 border-2 border-slate-500 rounded-lg shadow-sm text-slate-900 bg-white placeholder:text-slate-500 focus:border-teal-700 focus:ring-2 focus:ring-teal-600"
            placeholder="Contoh: Pasien lebih nyaman membaca tulisan singkat."
        >{{ old('notes', $profile?->notes) }}</textarea>
        <x-input-error :messages="$errors->get('notes')" class="mt-2" />
    </div>

    <div class="flex flex-col sm:flex-row gap-4 pt-2">
        <x-primary-button class="min-h-[52px] px-6 py-3">
            {{ $submitLabel }}
        </x-primary-button>
        <a
            href="{{ $cancelUrl }}"
            class="inline-flex items-center justify-center min-h-[52px] px-6 py-3 bg-white border-2 border-slate-700 text-slate-900 text-lg font-semibold rounded-lg hover:bg-slate-100 focus:outline-none focus-visible:ring-4 focus-visible:ring-teal-600 focus-visible:ring-offset-2 transition-colors duration-150"
        >
            Batal
        </a>
    </div>
</div>
