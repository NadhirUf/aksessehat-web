<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Http\Requests\Petugas\StoreMessageRequest;
use App\Models\Message;
use App\Models\Visit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class MessageController extends Controller
{
    public function store(StoreMessageRequest $request, Visit $visit): RedirectResponse
    {
        Gate::authorize('petugas.visit.message', $visit);

        Message::createForVisit(
            $visit,
            $request->user(),
            $request->validated('phrase_template_id'),
            $request->validated('body')
        );

        return redirect()
            ->route('petugas.kunjungan.show', $visit)
            ->with('status', 'Pesan berhasil dikirim.');
    }
}
