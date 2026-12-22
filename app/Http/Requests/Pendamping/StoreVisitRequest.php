<?php

namespace App\Http\Requests\Pendamping;

use App\Models\Visit;

class StoreVisitRequest extends VisitRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Visit::class) ?? false;
    }
}
