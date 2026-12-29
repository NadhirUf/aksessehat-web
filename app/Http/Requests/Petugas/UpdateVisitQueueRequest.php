<?php

namespace App\Http\Requests\Petugas;

use App\Models\Visit;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateVisitQueueRequest extends FormRequest
{
    public function authorize(): bool
    {
        $visit = $this->route('visit');

        return $visit instanceof Visit
            && ($this->user()?->can('petugas.visit.manageQueue', $visit) ?? false);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'queue_status' => [
                'nullable',
                'string',
                Rule::in([
                    Visit::QUEUE_MENUNGGU_CHECKIN,
                    Visit::QUEUE_CHECKIN,
                    Visit::QUEUE_DIPANGGIL,
                    Visit::QUEUE_DIPERIKSA,
                ]),
            ],
            'room_name' => ['nullable', 'string', 'max:255'],
            'doctor_name' => ['nullable', 'string', 'max:255'],
            'companion_staff_name' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'queue_status.in' => 'Status antrian tidak valid.',
            'room_name.max' => 'Nama ruangan maksimal 255 karakter.',
            'doctor_name.max' => 'Nama dokter maksimal 255 karakter.',
            'companion_staff_name.max' => 'Nama pendamping RS maksimal 255 karakter.',
        ];
    }
}
