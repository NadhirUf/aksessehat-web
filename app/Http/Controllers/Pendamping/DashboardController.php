<?php

namespace App\Http\Controllers\Pendamping;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $userId = $request->user()->id;

        $patientCount = Patient::whereHas(
            'caregivers',
            fn ($query) => $query->where('users.id', $userId)
        )->count();

        return view('pendamping.dashboard', compact('patientCount'));
    }
}
