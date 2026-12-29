<?php

use App\Http\Controllers\Petugas\DashboardController;
use App\Http\Controllers\Petugas\MessageController as PetugasMessageController;
use App\Http\Controllers\Petugas\ServiceRequestController as PetugasServiceRequestController;
use App\Http\Controllers\Petugas\VisitController as PetugasVisitController;
use App\Http\Controllers\PetugasController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:petugas'])
    ->prefix('petugas')
    ->name('petugas.')
    ->group(function () {
        Route::get('/dashboard', DashboardController::class)->name('dashboard');
        Route::get('/cari', [PetugasVisitController::class, 'lookup'])->name('kunjungan.lookup');
        Route::get('/kunjungan', [PetugasVisitController::class, 'index'])->name('kunjungan.index');
        Route::get('/kunjungan/{visit}', [PetugasVisitController::class, 'show'])->name('kunjungan.show');
        Route::patch('/kunjungan/{visit}/antrean', [PetugasVisitController::class, 'updateQueue'])->name('kunjungan.queue');
        Route::patch('/kunjungan/{visit}/selesai', [PetugasVisitController::class, 'complete'])->name('kunjungan.complete');
        Route::patch('/layanan/{serviceRequest}/aksi', [PetugasServiceRequestController::class, 'updateAction'])->name('layanan.action');
        Route::post('/kunjungan/{visit}/pesan', [PetugasMessageController::class, 'store'])->name('kunjungan.pesan.store');
    });

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('petugas', PetugasController::class)->parameters(['petugas' => 'petugas']);
});
