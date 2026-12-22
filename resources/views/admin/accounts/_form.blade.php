@php($isPatient = $meta['key'] === 'pasien')
<div class="space-y-5">
    <div>
        <x-input-label for="name" :value="'Nama '.$meta['label']" class="text-base sm:text-lg font-semibold text-slate-900" />
        <x-text-input
            id="name"
            name="name"
            type="text"
            class="mt-1.5 block w-full min-h-[44px] text-base sm:text-lg py-2.5 px-3.5"
            :value="old('name', $account?->name)"
            required
            autofocus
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
            :value="old('email', $account?->email)"
            required
        />
        <x-input-error :messages="$errors->get('email')" class="mt-2" />
    </div>

    @if ($isPatient && $account === null)
        <div>
            <x-input-label for="patient_id" value="Hubungkan ke Data Pasien (Opsional)" class="text-base sm:text-lg font-semibold text-slate-900" />
            <select
                id="patient_id"
                name="patient_id"
                class="mt-1.5 block w-full min-h-[44px] text-base sm:text-lg py-2.5 px-3.5 border-2 border-slate-500 rounded-lg shadow-sm text-slate-900 bg-white focus:border-teal-700 focus:ring-2 focus:ring-teal-600"
            >
                <option value="">-- Tanpa data pasien --</option>
                @foreach ($patients as $patient)
                    <option value="{{ $patient->id }}" @selected((string) old('patient_id') === (string) $patient->id)>
                        {{ $patient->name }}
                    </option>
                @endforeach
            </select>
            <p class="mt-2 text-base text-slate-700">Hanya data pasien yang belum punya akun yang tampil.</p>
            <x-input-error :messages="$errors->get('patient_id')" class="mt-2" />
        </div>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <x-input-label
                for="password"
                :value="$account ? 'Kata Sandi Baru (Kosongkan jika tidak diubah)' : 'Kata Sandi (Minimal 8 karakter)'"
                class="text-base sm:text-lg font-semibold text-slate-900"
            />
            <x-text-input
                id="password"
                name="password"
                type="password"
                class="mt-1.5 block w-full min-h-[44px] text-base sm:text-lg py-2.5 px-3.5"
                :required="$account === null"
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
                :required="$account === null"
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
