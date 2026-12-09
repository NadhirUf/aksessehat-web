<?php

namespace App\Http\Requests\Pendamping;

use App\Models\Patient;

class UpdatePatientRequest extends PatientRequest
{
    public function authorize(): bool
    {
        $patient = $this->route('patient');

        return $patient instanceof Patient
            && ($this->user()?->can('update', $patient) ?? false);
    }
}
