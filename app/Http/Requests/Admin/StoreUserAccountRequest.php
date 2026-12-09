<?php

namespace App\Http\Requests\Admin;

class StoreUserAccountRequest extends UserAccountRequest
{
    /**
     * @return array<int, string>
     */
    protected function passwordRules(): array
    {
        return ['required', 'string', 'min:8', 'confirmed'];
    }
}
