<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AlatOlahragaController;

// Semua user yang login (admin & staff) boleh lihat
Route::get('/alat-olahraga', [AlatOlahragaController::class, 'index'])
    ->name('alat-olahraga.index');

Route::get('/api/alat-olahraga', function () {
    return \App\Models\AlatOlahraga::all();
});

// Khusus admin
Route::middleware('role:admin')->group(function () {

    Route::get('/alat-olahraga/create', [AlatOlahragaController::class, 'create'])
        ->name('alat-olahraga.create');

    Route::post('/alat-olahraga', [AlatOlahragaController::class, 'store'])
        ->name('alat-olahraga.store');

    Route::get('/alat-olahraga/{alat}/edit', [AlatOlahragaController::class, 'edit'])
        ->name('alat-olahraga.edit');

    Route::put('/alat-olahraga/{alat}', [AlatOlahragaController::class, 'update'])
        ->name('alat-olahraga.update');

    Route::delete('/alat-olahraga/{alat}', [AlatOlahragaController::class, 'destroy'])
        ->name('alat-olahraga.destroy');
});