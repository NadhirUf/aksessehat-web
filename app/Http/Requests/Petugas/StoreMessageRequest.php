<?php

namespace App\Http\Requests\Petugas;

use App\Http\Requests\VisitMessageRequest;
use App\Models\Visit;

class StoreMessageRequest extends VisitMessageRequest
{
    public function authorize(): bool
    {
        $visit = $this->route('visit');

        return $visit instanceof Visit
            && ($this->user()?->can('petugas.visit.message', $visit) ?? false);
    }
}
