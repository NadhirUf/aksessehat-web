<?php

namespace App\Http\Controllers;

use App\Models\Hospital;
use App\Models\Visit;
use Illuminate\View\View;

class QueueDisplayController extends Controller
{
    public function show(Hospital $hospital): View
    {
        $visits = Visit::query()
            ->where('hospital_id', $hospital->id)
            ->where('status', Visit::STATUS_TERJADWAL)
            ->whereDate('scheduled_at', '>=', today())
            ->orderByRaw("CASE queue_status WHEN 'dipanggil' THEN 1 WHEN 'diperiksa' THEN 2 WHEN 'checkin' THEN 3 ELSE 4 END")
            ->orderBy('queue_number')
            ->orderBy('scheduled_at')
            ->limit(20)
            ->get();

        $calledVisits = $visits->where('queue_status', Visit::QUEUE_DIPANGGIL)->values();

        return view('tickets.queue-board', [
            'hospital' => $hospital->load('facilities'),
            'calledVisits' => $calledVisits,
            'visits' => $visits,
        ]);
    }
}
