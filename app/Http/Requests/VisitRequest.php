<?php

namespace App\Http\Requests;

use App\Models\Patient;
use App\Models\Visit;
use App\Support\ServiceRequestOptions;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VisitRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        if (! $user || $user->role !== 'pendamping') {
            return false;
        }

        $patientId = $this->input('patient_id');

        if (is_numeric($patientId)) {
            $patient = Patient::find((int) $patientId);

            if ($patient && ! $user->can('create', [Visit::class, $patient])) {
                return false;
            }
        }

        return true;
    }

    public function rules(): array
    {
        return [
            'patient_id' => ['required', 'integer', 'exists:patients,id'],
            'hospital_id' => ['required', 'integer', 'exists:hospitals,id'],
            'department' => ['required', 'string', 'max:100'],
            'scheduled_at' => ['required', 'date', 'after_or_equal:now'],
            'service_requests' => ['nullable', 'array'],
            'service_requests.*' => ['string', Rule::in(array_keys(ServiceRequestOptions::TYPES))],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'patient_id.required' => 'Pilih pasien terlebih dahulu',
            'patient_id.integer' => 'Pilihan pasien tidak benar',
            'patient_id.exists' => 'Pasien tidak ditemukan',
            'hospital_id.required' => 'Pilih rumah sakit tujuan',
            'hospital_id.integer' => 'Pilihan rumah sakit tidak benar',
            'hospital_id.exists' => 'Rumah sakit tidak ditemukan',
            'department.required' => 'Poli tujuan wajib diisi',
            'department.max' => 'Nama poli terlalu panjang',
            'scheduled_at.required' => 'Tanggal dan jam kunjungan wajib diisi',
            'scheduled_at.date' => 'Format tanggal dan jam tidak benar',
            'scheduled_at.after_or_equal' => 'Tanggal dan jam tidak boleh di masa lalu',
            'service_requests.array' => 'Pilihan kebutuhan layanan tidak benar',
            'service_requests.*.in' => 'Pilihan kebutuhan layanan tidak benar',
            'notes.max' => 'Catatan maksimal 500 huruf',
        ];
    }

    /** Hanya kolom kunjungan yang boleh diisi dari form. */
    public function visitData(): array
    {
        return $this->safe()->only(['hospital_id', 'department', 'scheduled_at']);
    }

    /** Daftar jenis permintaan layanan unik yang dipilih. */
    public function serviceRequestTypes(): array
    {
        return array_values(array_unique((array) $this->validated('service_requests', [])));
    }

    public function serviceRequestNotes(): ?string
    {
        $notes = $this->validated('notes');

        return $notes !== null && trim($notes) !== '' ? trim($notes) : null;
    }
}
