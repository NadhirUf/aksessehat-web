<?php

use App\Http\Controllers\Pendamping\DashboardController;
use App\Http\Controllers\Pendamping\PatientController;
use App\Http\Controllers\Pendamping\VisitController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:pendamping'])
    ->prefix('pendamping')
    ->name('pendamping.')
    ->group(function () {
        Route::get('/dashboard', DashboardController::class)->name('dashboard');

        Route::resource('pasien', PatientController::class)
            ->parameters(['pasien' => 'patient'])
            ->names('patients');

        Route::resource('kunjungan', VisitController::class)
            ->only(['index', 'create', 'store', 'show'])
            ->parameters(['kunjungan' => 'visit'])
            ->names('visits');
    });
