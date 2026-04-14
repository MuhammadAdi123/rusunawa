<?php

require __DIR__.'/auth.php';
use App\Http\Controllers\DashboardController;

// default dashboard redirect
Route::get('/dashboard', function () {
    if (auth()->user()->role == 'admin') {
        return redirect('/admin/dashboard');
    } else {
        return redirect('/penghuni/dashboard');
    }
})->middleware(['auth'])->name('dashboard');

// ADMIN
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'admin']);
});
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('tagihan', \App\Http\Controllers\TagihanController::class);
});

// PENGHUNI
Route::middleware(['auth', 'role:penghuni'])->group(function () {
    Route::get('/penghuni/dashboard', [DashboardController::class, 'penghuni']);

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('penghuni', \App\Http\Controllers\PenghuniController::class);
});
});