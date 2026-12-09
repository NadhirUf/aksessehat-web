<div class="space-y-5">
    <div>
        <x-input-label for="type" value="Jenis Layanan yang Dibutuhkan" class="font-semibold" />
        <select
            id="type"
            name="type"
            required
            class="mt-2 block w-full min-h-[48px] text-lg px-4 py-3 border-2 border-slate-500 rounded-lg shadow-sm text-slate-900 bg-white focus:border-teal-700 focus:ring-2 focus:ring-teal-600"
        >
            <option value="">-- Pilih layanan --</option>
            @foreach (\App\Models\ServiceRequest::TYPES as $value => $label)
                <option value="{{ $value }}" @selected(old('type', $serviceRequest->type) === $value)>
                    {{ $label }}
                </option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('type')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="service_notes" value="Catatan Permintaan (Opsional)" class="font-semibold" />
        <textarea
            id="service_notes"
            name="notes"
            rows="3"
            class="mt-2 block w-full min-h-[108px] text-lg px-4 py-3 border-2 border-slate-500 rounded-lg shadow-sm text-slate-900 bg-white placeholder:text-slate-500 focus:border-teal-700 focus:ring-2 focus:ring-teal-600"
        >{{ old('notes', $serviceRequest->notes) }}</textarea>
        <x-input-error :messages="$errors->get('notes')" class="mt-2" />
    </div>

    <div class="flex flex-col sm:flex-row gap-3 pt-2">
        <x-primary-button class="min-h-[52px] px-6 py-3">
            Simpan Perubahan
        </x-primary-button>
        <a
            href="{{ $cancelUrl }}"
            class="inline-flex items-center justify-center min-h-[52px] px-6 py-3 bg-white border-2 border-slate-700 text-slate-900 text-lg font-semibold rounded-lg hover:bg-slate-100 focus:outline-none focus-visible:ring-4 focus-visible:ring-teal-600 focus-visible:ring-offset-2 transition-colors duration-150"
        >
            Batal
        </a>
    </div>
</div>
