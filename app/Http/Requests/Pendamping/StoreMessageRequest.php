<?php

namespace App\Http\Requests\Pendamping;

use App\Http\Requests\VisitMessageRequest;
use App\Models\Visit;

class StoreMessageRequest extends VisitMessageRequest
{
    public function authorize(): bool
    {
        $visit = $this->route('visit');

        return $visit instanceof Visit
            && ($this->user()?->can('sendMessage', $visit) ?? false);
    }
}
