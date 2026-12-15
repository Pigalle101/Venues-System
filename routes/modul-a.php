<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LapanganController;

// Semua user yang login (admin & staff) boleh lihat
Route::get('/lapangan', [LapanganController::class, 'index'])
    ->name('lapangan.index');

Route::get('/api/lapangan', function () {
    return \App\Models\Lapangan::all();
});

// Khusus admin
Route::middleware('role:admin')->group(function () {

    Route::get('/lapangan/create', [LapanganController::class, 'create'])
        ->name('lapangan.create');

    Route::post('/lapangan', [LapanganController::class, 'store'])
        ->name('lapangan.store');

    Route::get('/lapangan/{lapangan}/edit', [LapanganController::class, 'edit'])
        ->name('lapangan.edit');

    Route::put('/lapangan/{lapangan}', [LapanganController::class, 'update'])
        ->name('lapangan.update');

    Route::delete('/lapangan/{lapangan}', [LapanganController::class, 'destroy'])
        ->name('lapangan.destroy');
});
