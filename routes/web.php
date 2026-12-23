<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Controller Admin
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\RentalItemController;
use App\Http\Controllers\Admin\RentalOrderController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DestinationController;
use App\Http\Controllers\Admin\CulturalEventController;
use App\Http\Controllers\Admin\TenantController;
use App\Http\Controllers\Admin\TicketValidationController;
use App\Http\Controllers\Admin\ReportController;


// ==========================================
// ROUTING WISATAWAN
// ==========================================

require __DIR__.'/wisatawan.php';


// ==========================================
// AUTHENTICATION
// ==========================================

Route::middleware('guest')->group(function () {

    // Login dan Register Wisatawan
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->defaults('portal', 'wisatawan')
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->defaults('portal', 'wisatawan');

    Route::get('/register', [AuthController::class, 'showRegisterWisatawan'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'registerWisatawan']);


    // Login dan Register UMKM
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


// ==========================================
// LOGOUT
// ==========================================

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

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');


        // Penyewaan Alat dan Kendaraan
        Route::resource('rentals', RentalItemController::class)
            ->except(['show']);

        Route::get('/rental-orders', [RentalOrderController::class, 'index'])
            ->name('rental-orders.index');

        Route::patch('/rental-orders/{order}/payment', [RentalOrderController::class, 'confirmPayment'])
            ->name('rental-orders.payment');

        Route::patch('/rental-orders/{order}/status', [RentalOrderController::class, 'updateStatus'])
            ->name('rental-orders.status');


        // CRUD Kategori
        Route::resource('categories', CategoryController::class)
            ->except(['show']);


        // CRUD Destinasi Wisata
        Route::resource('destinations', DestinationController::class)
            ->except(['show']);


        // CRUD Event dan Kesenian
        Route::resource('events', CulturalEventController::class)
            ->except(['show']);


        // Pengelolaan Tenant UMKM
        Route::get('/tenants', [TenantController::class, 'index'])
            ->name('tenants.index');

        Route::get('/tenants/{tenant}', [TenantController::class, 'show'])
            ->name('tenants.show');

        Route::patch('/tenants/{tenant}/approve', [TenantController::class, 'approve'])
            ->name('tenants.approve');

        Route::patch('/tenants/{tenant}/reject', [TenantController::class, 'reject'])
            ->name('tenants.reject');

        Route::delete('/tenants/{tenant}', [TenantController::class, 'destroy'])
            ->name('tenants.destroy');


        // Validasi E-Ticket
        Route::get('/tickets', [TicketValidationController::class, 'index'])
            ->name('tickets.index');

        Route::post('/tickets/validate', [TicketValidationController::class, 'validateTicket'])
            ->name('tickets.validate');


        // Laporan Admin
        Route::get('/reports', [ReportController::class, 'index'])
            ->name('reports.index');

    });


// ==========================================
// ROUTING TENANT UMKM
// ==========================================

Route::middleware([
    'auth',
    'role:umkm',
    'tenant.approved'
])
    ->prefix('umkm')
    ->name('umkm.')
    ->group(function () {

        Route::get('/dashboard', function () {
            return view('umkm.dashboard');
        })->name('dashboard');

        // Route UMKM lainnya ditambahkan di sini

    });


// ==========================================
// ROUTING WISATAWAN TERLINDUNGI
// ==========================================

Route::middleware(['auth', 'role:wisatawan'])
    ->group(function () {

        // Route wisatawan lainnya ditambahkan di sini

    });
