<div class="space-y-5">
    <div>
        <x-input-label for="name" value="Nama Petugas" class="text-base sm:text-lg font-semibold text-slate-900" />
        <x-text-input
            id="name"
            name="name"
            type="text"
            class="mt-1.5 block w-full min-h-[44px] text-base sm:text-lg py-2.5 px-3.5"
            :value="old('name', $staff?->name)"
            required
            autofocus
            placeholder="Contoh: Siti Aminah"
        />
        <x-input-error :messages="$errors->get('name')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="email" value="Email" class="text-base sm:text-lg font-semibold text-slate-900" />
        <x-text-input
            id="email"
            name="email"
            type="email"
            class="mt-1.5 block w-full min-h-[44px] text-base sm:text-lg py-2.5 px-3.5"
            :value="old('email', $staff?->email)"
            required
            placeholder="Contoh: petugas1@aksessehat.test"
        />
        <x-input-error :messages="$errors->get('email')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="hospital_id" value="Rumah Sakit" class="text-base sm:text-lg font-semibold text-slate-900" />
        <select
            id="hospital_id"
            name="hospital_id"
            required
            class="mt-1.5 block w-full min-h-[44px] text-base sm:text-lg py-2.5 px-3.5 border-2 border-slate-500 rounded-lg shadow-sm text-slate-900 bg-white focus:border-teal-700 focus:ring-2 focus:ring-teal-600"
        >
            <option value="">-- Pilih Rumah Sakit --</option>
            @foreach ($hospitals as $hospital)
                <option value="{{ $hospital->id }}" @selected((string) old('hospital_id', $staff?->hospital_id) === (string) $hospital->id)>
                    {{ $hospital->name }} ({{ $hospital->city }})
                </option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('hospital_id')" class="mt-2" />
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <x-input-label
                for="password"
                :value="$staff ? 'Kata Sandi Baru (Kosongkan jika tidak diubah)' : 'Kata Sandi (Minimal 8 karakter)'"
                class="text-base sm:text-lg font-semibold text-slate-900"
            />
            <x-text-input
                id="password"
                name="password"
                type="password"
                class="mt-1.5 block w-full min-h-[44px] text-base sm:text-lg py-2.5 px-3.5"
                :required="$staff === null"
                autocomplete="new-password"
            />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password_confirmation" value="Ulangi Kata Sandi" class="text-base sm:text-lg font-semibold text-slate-900" />
            <x-text-input
                id="password_confirmation"
                name="password_confirmation"
                type="password"
                class="mt-1.5 block w-full min-h-[44px] text-base sm:text-lg py-2.5 px-3.5"
                :required="$staff === null"
                autocomplete="new-password"
            />
        </div>
    </div>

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
