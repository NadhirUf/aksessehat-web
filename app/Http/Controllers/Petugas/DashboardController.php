<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $hospital = $request->user()
            ->hospital()
            ->withCount('visits')
            ->first();

        return view('petugas.dashboard', [
            'hospital' => $hospital,
            'visitCount' => $hospital?->visits_count ?? 0,
        ]);
    }
}
