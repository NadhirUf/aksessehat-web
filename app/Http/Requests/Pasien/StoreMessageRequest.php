<?php

namespace App\Http\Requests\Pasien;

use App\Http\Requests\VisitMessageRequest;
use App\Models\Visit;

class StoreMessageRequest extends VisitMessageRequest
{
    public function authorize(): bool
    {
        $visit = $this->route('visit');

        return $visit instanceof Visit
            && ($this->user()?->can('pasien.visit.message', $visit) ?? false);
    }
}
