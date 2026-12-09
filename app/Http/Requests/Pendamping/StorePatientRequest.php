<?php

namespace App\Http\Requests\Pendamping;

use App\Models\Patient;

class StorePatientRequest extends PatientRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Patient::class) ?? false;
    }
}
