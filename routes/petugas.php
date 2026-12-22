<?php

use App\Http\Controllers\Petugas\DashboardController;
use App\Http\Controllers\PetugasController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:petugas'])
    ->prefix('petugas')
    ->name('petugas.')
    ->group(function () {
        Route::get('/dashboard', DashboardController::class)->name('dashboard');
    });

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('petugas', PetugasController::class)->parameters(['petugas' => 'petugas']);
});
