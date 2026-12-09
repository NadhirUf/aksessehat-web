<?php

namespace App\Http\Requests\Pendamping;

use App\Models\CommunicationProfile;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

abstract class PatientRequest extends FormRequest
{
    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'birth_date' => ['nullable', 'date', 'before_or_equal:today'],
            'disability_types' => ['required', 'array', 'min:1'],
            'disability_types.*' => ['required', 'string', Rule::in(array_keys(CommunicationProfile::DISABILITY_TYPES))],
            'preferred_methods' => ['required', 'array', 'min:1'],
            'preferred_methods.*' => ['required', 'string', Rule::in(array_keys(CommunicationProfile::PREFERRED_METHODS))],
            'needs_interpreter' => ['required', 'boolean'],
            'needs_companion' => ['required', 'boolean'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama pasien wajib diisi.',
            'name.string' => 'Nama pasien harus berupa teks.',
            'name.max' => 'Nama pasien maksimal 255 karakter.',
            'birth_date.date' => 'Tanggal lahir harus berupa tanggal yang valid.',
            'birth_date.before_or_equal' => 'Tanggal lahir tidak boleh lebih dari hari ini.',
            'disability_types.required' => 'Pilih minimal satu jenis disabilitas.',
            'disability_types.array' => 'Format jenis disabilitas tidak valid.',
            'disability_types.min' => 'Pilih minimal satu jenis disabilitas.',
            'disability_types.*.in' => 'Pilihan jenis disabilitas tidak valid.',
            'preferred_methods.required' => 'Pilih minimal satu cara komunikasi.',
            'preferred_methods.array' => 'Format cara komunikasi tidak valid.',
            'preferred_methods.min' => 'Pilih minimal satu cara komunikasi.',
            'preferred_methods.*.in' => 'Pilihan cara komunikasi tidak valid.',
            'needs_interpreter.required' => 'Pilih apakah pasien memerlukan juru bahasa.',
            'needs_interpreter.boolean' => 'Pilihan perlu juru bahasa tidak valid.',
            'needs_companion.required' => 'Pilih apakah pasien memerlukan pendamping.',
            'needs_companion.boolean' => 'Pilihan perlu pendamping tidak valid.',
            'notes.string' => 'Catatan harus berupa teks.',
            'notes.max' => 'Catatan maksimal 1000 karakter.',
        ];
    }
}
