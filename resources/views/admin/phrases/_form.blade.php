@php
    $isActive = old('is_active', $phrase ? ($phrase->is_active ? '1' : '0') : '1');
@endphp

<div class="space-y-5">
    <div>
        <x-input-label for="category" value="Kategori" class="text-base sm:text-lg font-semibold text-slate-900" />
        <select
            id="category"
            name="category"
            required
            class="mt-1.5 block w-full min-h-[44px] text-base sm:text-lg py-2.5 px-3.5 border-2 border-slate-500 rounded-lg shadow-sm text-slate-900 bg-white focus:border-teal-700 focus:ring-2 focus:ring-teal-600"
        >
            <option value="">-- Pilih Kategori --</option>
            @foreach (\App\Models\PhraseTemplate::CATEGORIES as $value => $label)
                <option value="{{ $value }}" @selected(old('category', $phrase?->category) === $value)>
                    {{ $label }}
                </option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('category')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="text" value="Teks Frasa Cepat" class="text-base sm:text-lg font-semibold text-slate-900" />
        <x-text-input
            id="text"
            name="text"
            type="text"
            class="mt-1.5 block w-full min-h-[44px] text-base sm:text-lg py-2.5 px-3.5"
            :value="old('text', $phrase?->text)"
            required
            placeholder="Contoh: Tolong bicara lebih pelan."
        />
        <x-input-error :messages="$errors->get('text')" class="mt-2" />
    </div>

    <fieldset class="border-2 border-slate-300 rounded-xl p-4 bg-slate-50/70">
        <legend class="px-2 text-lg font-semibold text-slate-900">Status Frasa</legend>
        <div class="mt-2 grid grid-cols-1 sm:grid-cols-2 gap-3">
            <label class="flex items-center gap-3 min-h-[44px] p-3 border-2 border-slate-400 rounded-lg bg-white hover:bg-teal-50 cursor-pointer">
                <input
                    type="radio"
                    name="is_active"
                    value="1"
                    @checked((string) $isActive === '1')
                    class="h-5 w-5 border-2 border-slate-700 text-teal-700 focus:ring-teal-600"
                >
                <span class="text-base font-medium text-slate-900">Aktif (ditampilkan)</span>
            </label>
            <label class="flex items-center gap-3 min-h-[44px] p-3 border-2 border-slate-400 rounded-lg bg-white hover:bg-teal-50 cursor-pointer">
                <input
                    type="radio"
                    name="is_active"
                    value="0"
                    @checked((string) $isActive === '0')
                    class="h-5 w-5 border-2 border-slate-700 text-teal-700 focus:ring-teal-600"
                >
                <span class="text-base font-medium text-slate-900">Nonaktif</span>
            </label>
        </div>
        <x-input-error :messages="$errors->get('is_active')" class="mt-2" />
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
