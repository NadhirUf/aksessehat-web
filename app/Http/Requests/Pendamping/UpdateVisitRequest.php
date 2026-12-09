<?php

namespace App\Http\Requests\Pendamping;

use App\Models\Visit;

class UpdateVisitRequest extends VisitRequest
{
    public function authorize(): bool
    {
        $visit = $this->route('visit');

        return $visit instanceof Visit
            && ($this->user()?->can('update', $visit) ?? false);
    }
}
