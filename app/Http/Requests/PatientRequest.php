<?php

namespace App\Http\Requests;

use App\Support\CommunicationOptions;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PatientRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Akses ke pasien tertentu dijaga oleh PatientPolicy di controller.
        return $this->user()?->role === 'pendamping';
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'needs_interpreter' => $this->boolean('needs_interpreter'),
            'needs_companion' => $this->boolean('needs_companion'),
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'birth_date' => ['required', 'date', 'before_or_equal:today'],
            'disability_types' => ['required', 'array', 'min:1'],
            'disability_types.*' => ['string', Rule::in(array_keys(CommunicationOptions::DISABILITY_TYPES))],
            'preferred_methods' => ['required', 'array', 'min:1'],
            'preferred_methods.*' => ['string', Rule::in(array_keys(CommunicationOptions::PREFERRED_METHODS))],
            'needs_interpreter' => ['boolean'],
            'needs_companion' => ['boolean'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama wajib diisi.',
            'name.max' => 'Nama terlalu panjang.',
            'birth_date.required' => 'Tanggal lahir wajib diisi.',
            'birth_date.date' => 'Tanggal lahir tidak benar.',
            'birth_date.before_or_equal' => 'Tanggal lahir tidak boleh hari ini atau nanti.',
            'disability_types.required' => 'Pilih minimal satu jenis disabilitas.',
            'disability_types.min' => 'Pilih minimal satu jenis disabilitas.',
            'disability_types.*.in' => 'Pilihan jenis disabilitas tidak benar.',
            'preferred_methods.required' => 'Pilih minimal satu cara berkomunikasi.',
            'preferred_methods.min' => 'Pilih minimal satu cara berkomunikasi.',
            'preferred_methods.*.in' => 'Pilihan cara berkomunikasi tidak benar.',
            'notes.max' => 'Catatan terlalu panjang. Maksimal 500 huruf.',
        ];
    }

    /** Hanya kolom pasien. created_by diisi di controller, bukan dari input. */
    public function patientData(): array
    {
        return $this->safe()->only(['name', 'birth_date']);
    }

    /** Hanya kolom profil komunikasi. */
    public function profileData(): array
    {
        return $this->safe()->only([
            'disability_types',
            'preferred_methods',
            'needs_interpreter',
            'needs_companion',
            'notes',
        ]);
    }
}
