<?php

namespace App\Http\Requests\Admin;

class UpdateStaffRequest extends StaffRequest
{
    /**
     * @return array<int, string>
     */
    protected function passwordRules(): array
    {
        return ['nullable', 'string', 'min:8', 'confirmed'];
    }
}
