<?php

use Illuminate\Support\Facades\Route;

// Semua rute di sini: wajib login dan berperan petugas
Route::middleware(['auth', 'role:petugas'])
    ->prefix('petugas')        // alamat diawali /petugas
    ->name('petugas.')         // nama rute diawali petugas.
    ->group(function () {
        Route::view('/dashboard', 'petugas.dashboard')->name('dashboard');
    });