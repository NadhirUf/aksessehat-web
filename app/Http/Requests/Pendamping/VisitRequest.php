<?php

namespace App\Http\Requests\Pendamping;

use App\Models\Visit;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

abstract class VisitRequest extends FormRequest
{
    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'patient_id' => [
                'required',
                'integer',
                Rule::exists('caregiver_links', 'patient_id')->where('user_id', $this->user()->id),
            ],
            'hospital_id' => ['required', 'integer', Rule::exists('hospitals', 'id')],
            'department' => ['required', 'string', 'max:255'],
            'doctor_name' => ['nullable', 'string', 'max:255'],
            'room_name' => ['nullable', 'string', 'max:255'],
            'guarantor' => ['nullable', 'string', Rule::in(array_keys(Visit::GUARANTORS))],
            'scheduled_at' => ['required', 'date', 'after:now'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'patient_id.required' => 'Pasien wajib dipilih.',
            'patient_id.integer' => 'Pilihan pasien tidak valid.',
            'patient_id.exists' => 'Pasien yang dipilih bukan pasien milik Anda.',
            'hospital_id.required' => 'Rumah sakit wajib dipilih.',
            'hospital_id.integer' => 'Pilihan rumah sakit tidak valid.',
            'hospital_id.exists' => 'Rumah sakit tidak ditemukan.',
            'department.required' => 'Poli atau layanan wajib diisi.',
            'department.string' => 'Poli atau layanan harus berupa teks.',
            'department.max' => 'Poli atau layanan maksimal 255 karakter.',
            'doctor_name.max' => 'Nama dokter maksimal 255 karakter.',
            'room_name.max' => 'Nama ruangan maksimal 255 karakter.',
            'guarantor.in' => 'Pilihan penjamin tidak valid.',
            'scheduled_at.required' => 'Jadwal kunjungan wajib diisi.',
            'scheduled_at.date' => 'Format jadwal kunjungan tidak valid.',
            'scheduled_at.after' => 'Jadwal kunjungan tidak boleh di masa lalu.',
            'notes.string' => 'Catatan harus berupa teks.',
            'notes.max' => 'Catatan maksimal 1000 karakter.',
        ];
    }
}
