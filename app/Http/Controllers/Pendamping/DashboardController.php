<?php

namespace App\Http\Controllers\Pendamping;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\Visit;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        $ownVisitIds = Visit::query()
            ->whereHas('patient.caregivers', fn ($query) => $query->where('users.id', $user->id))
            ->select('visits.id');

        $unreadCount = Message::query()
            ->whereIn('messages.visit_id', $ownVisitIds)
            ->unreadFor($user)
            ->count();

        return view('pendamping.dashboard', [
            'unreadCount' => $unreadCount,
        ]);
    }
}
