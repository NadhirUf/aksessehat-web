<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Http\Requests\Pasien\StoreMessageRequest;
use App\Models\Message;
use App\Models\Visit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class MessageController extends Controller
{
    public function store(StoreMessageRequest $request, Visit $visit): RedirectResponse
    {
        Gate::authorize('pasien.visit.message', $visit);

        Message::createForVisit(
            $visit,
            $request->user(),
            $request->validated('phrase_template_id'),
            $request->validated('body')
        );

        return redirect()
            ->route('pasien.kunjungan.show', $visit)
            ->with('status', 'Pesan berhasil dikirim.');
    }
}
