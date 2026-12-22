<?php

use App\Http\Controllers\HospitalController;
use App\Http\Controllers\HospitalFacilityController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    if (auth()->user()->role === 'pendamping') {
        return redirect()->route('pendamping.dashboard');
    }

    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('hospitals', HospitalController::class);
    Route::post('/hospitals/{hospital}/facilities', [HospitalFacilityController::class, 'store'])->name('hospitals.facilities.store');
    Route::put('/hospitals/{hospital}/facilities/{facility}', [HospitalFacilityController::class, 'update'])->name('hospitals.facilities.update');
    Route::delete('/hospitals/{hospital}/facilities/{facility}', [HospitalFacilityController::class, 'destroy'])->name('hospitals.facilities.destroy');
});

require __DIR__.'/auth.php';
require __DIR__.'/pendamping.php';
require __DIR__.'/petugas.php';
