<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;

Route::get('/', function () {
    return redirect()->route('customer.index');
});

// Register dan Login
Route::middleware('guest')->group(function () {

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.submit');

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');
});

// Admin dan Staff
Route::middleware('auth')->group(function () {

    Route::get('/customer', [CustomerController::class, 'index'])
        ->name('customer.index');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Khusus Admin
    Route::middleware('role:admin')->group(function () {

        Route::get('/customer/create', [CustomerController::class, 'create'])
            ->name('customer.create');

        Route::post('/customer', [CustomerController::class, 'store'])
            ->name('customer.store');

        Route::get('/customer/{customer}/edit', [CustomerController::class, 'edit'])
            ->name('customer.edit');

        Route::put('/customer/{customer}', [CustomerController::class, 'update'])
            ->name('customer.update');

        Route::delete('/customer/{customer}', [CustomerController::class, 'destroy'])
            ->name('customer.destroy');
    });
    // API Customer (sekarang wajib login)
    Route::get('/api/customers', function () {
        return \App\Models\Customer::all();
    });

    // Route modul A dan B (otomatis ada di dalam auth)
    require __DIR__ . '/modul-a.php';
    require __DIR__ . '/modul-b.php';

});

// Endpoint API untuk praktikum deployment (tanpa login)
Route::get('/api/alat-olahraga', function () {
    return \App\Models\AlatOlahraga::all();
});
