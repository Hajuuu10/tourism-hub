<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// ---------- Publik (beranda, wisata, event, tenant) ----------
require __DIR__.'/public.php';

// ---------- Auth (hanya untuk yang belum login) ----------
Route::middleware('guest')->group(function () {
    // Wisatawan
    Route::get('/login', [AuthController::class, 'showLogin'])->defaults('portal', 'wisatawan')->name('login');
    Route::post('/login', [AuthController::class, 'login'])->defaults('portal', 'wisatawan');
    Route::get('/register', [AuthController::class, 'showRegisterWisatawan'])->name('register');
    Route::post('/register', [AuthController::class, 'registerWisatawan']);

    // UMKM
    Route::get('/umkm/login', [AuthController::class, 'showLogin'])->defaults('portal', 'umkm')->name('umkm.login');
    Route::post('/umkm/login', [AuthController::class, 'login'])->defaults('portal', 'umkm');
    Route::get('/umkm/register', [AuthController::class, 'showRegisterUmkm'])->name('umkm.register');
    Route::post('/umkm/register', [AuthController::class, 'registerUmkm']);

    // Admin
    Route::get('/admin/login', [AuthController::class, 'showLogin'])->defaults('portal', 'admin')->name('admin.login');
    Route::post('/admin/login', [AuthController::class, 'login'])->defaults('portal', 'admin');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ---------- Admin Dinas ----------
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    // Tahap 3: CRUD kategori, destinasi, event
});

// ---------- UMKM ----------
Route::middleware(['auth', 'role:umkm'])->prefix('umkm')->name('umkm.')->group(function () {
    Route::get('/dashboard', fn () => view('umkm.dashboard'))->name('dashboard');
    // Tahap 4: profil, pengajuan booth
});

// ---------- Wisatawan ----------
Route::middleware(['auth', 'role:wisatawan'])->group(function () {
    // Batch 2 dst.: keranjang, itinerary, booking
});