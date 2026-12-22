@csrf
@if (isset($petugas))
    @method('PUT')
@endif

<div class="space-y-5">
    <div>
        <x-input-label for="name" value="Nama petugas" />
        <x-text-input id="name" name="name" type="text" required maxlength="255" class="mt-1 block min-h-12 w-full text-lg" :value="old('name', $petugas->name ?? '')" />
        <x-input-error :messages="$errors->get('name')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="email" value="Email untuk login" />
        <x-text-input id="email" name="email" type="email" required maxlength="255" autocomplete="email" class="mt-1 block min-h-12 w-full text-lg" :value="old('email', $petugas->email ?? '')" />
        <x-input-error :messages="$errors->get('email')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="hospital_id" value="Rumah sakit penugasan" />
        <select id="hospital_id" name="hospital_id" required class="mt-1 block min-h-12 w-full rounded-md border-gray-300 text-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            <option value="">Pilih rumah sakit</option>
            @foreach ($hospitals as $hospital)
                <option value="{{ $hospital->id }}" @selected((string) old('hospital_id', $petugas->hospital_id ?? '') === (string) $hospital->id)>{{ $hospital->name }} — {{ $hospital->city }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('hospital_id')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="password" :value="isset($petugas) ? 'Kata sandi baru (kosongkan jika tidak diubah)' : 'Kata sandi'" />
        <x-text-input id="password" name="password" type="password" @required(! isset($petugas)) minlength="8" autocomplete="new-password" class="mt-1 block min-h-12 w-full text-lg" />
        <x-input-error :messages="$errors->get('password')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="password_confirmation" value="Konfirmasi kata sandi" />
        <x-text-input id="password_confirmation" name="password_confirmation" type="password" @required(! isset($petugas)) minlength="8" autocomplete="new-password" class="mt-1 block min-h-12 w-full text-lg" />
        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
    </div>

    <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
        <x-primary-button class="min-h-12 justify-center text-lg">Simpan</x-primary-button>
        <a href="{{ route('petugas.index') }}" class="inline-flex min-h-12 items-center justify-center rounded-xl border-2 border-slate-700 px-5 text-lg font-semibold text-slate-900">Batal</a>
    </div>
</div>
