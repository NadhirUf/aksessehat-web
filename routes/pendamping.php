<?php

use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:pendamping'])
    ->prefix('pendamping')
    ->name('pendamping.')
    ->group(function () {
        Route::view('/dashboard', 'pendamping.dashboard')->name('dashboard');
    });