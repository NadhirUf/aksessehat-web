<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Hospital;
use App\Models\PhraseTemplate;
use App\Models\User;
use App\Models\Visit;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'hospitalCount' => Hospital::query()->count(),
            'petugasCount' => User::query()->where('role', 'petugas')->count(),
            'pendampingCount' => User::query()->where('role', 'pendamping')->count(),
            'pasienCount' => User::query()->where('role', 'pasien')->count(),
            'visitCount' => Visit::query()->count(),
            'phraseCount' => PhraseTemplate::query()->count(),
        ]);
    }
}
