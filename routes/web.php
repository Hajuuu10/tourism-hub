<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\RentalItemController;
use App\Http\Controllers\Admin\RentalOrderController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;


// ==========================================
// ROUTING WISATAWAN
// ==========================================

require __DIR__.'/wisatawan.php';


// ==========================================
// AUTHENTICATION
// ==========================================

Route::middleware('guest')->group(function () {

    // Login dan register wisatawan
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->defaults('portal', 'wisatawan')
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->defaults('portal', 'wisatawan');

    Route::get('/register', [AuthController::class, 'showRegisterWisatawan'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'registerWisatawan']);


    // Login dan register UMKM
    Route::get('/umkm/login', [AuthController::class, 'showLogin'])
        ->defaults('portal', 'umkm')
        ->name('umkm.login');

    Route::post('/umkm/login', [AuthController::class, 'login'])
        ->defaults('portal', 'umkm');

    Route::get('/umkm/register', [AuthController::class, 'showRegisterUmkm'])
        ->name('umkm.register');

    Route::post('/umkm/register', [AuthController::class, 'registerUmkm']);


    // Login Admin
    Route::get('/admin/login', [AuthController::class, 'showLogin'])
        ->defaults('portal', 'admin')
        ->name('admin.login');

    Route::post('/admin/login', [AuthController::class, 'login'])
        ->defaults('portal', 'admin');

});


// Logout semua role
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


// ==========================================
// ROUTING ADMIN DINAS
// ==========================================

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Penyewaan alat/kendaraan
        Route::resource('rentals', RentalItemController::class)
            ->except('show');

        Route::get('/rental-orders', [RentalOrderController::class, 'index'])
            ->name('rental-orders.index');

        Route::patch('/rental-orders/{order}/payment', [RentalOrderController::class, 'confirmPayment'])
            ->name('rental-orders.payment');

        Route::patch('/rental-orders/{order}/status', [RentalOrderController::class, 'updateStatus'])
            ->name('rental-orders.status');

});


// ==========================================
// ROUTING TENANT UMKM
// ==========================================

Route::middleware(['auth', 'role:umkm'])
    ->prefix('umkm')
    ->name('umkm.')
    ->group(function () {

        Route::get('/dashboard', fn () => view('umkm.dashboard'))
            ->name('dashboard');

        // Tahap berikutnya: profil dan pengajuan booth

});
