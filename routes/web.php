<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Temporary local development routes
if (app()->isLocal()) {
    Route::prefix('sha')->name('sha.')->group(function () {

        Route::inertia('/portal/dashboard', 'Admin/Dashboard')
            ->name('portal.dashboard');

        Route::inertia('/vendor/dashboard', 'Vendor/Dashboard')
            ->name('vendor.dashboard');

        Route::inertia('/user/dashboard', 'Customer/Dashboard')
            ->name('user.dashboard');

    });
}