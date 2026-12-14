<?php

use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

// Semua halaman publik hanya bisa dibuka setelah login.
// Pengunjung yang belum login otomatis diarahkan ke /login.
Route::middleware('auth')->group(function () {
    Route::get('/', [PublicController::class, 'home'])->name('home');

    Route::get('/wisata', [PublicController::class, 'destinations'])->name('destinations.index');
    Route::get('/wisata/{destination}', [PublicController::class, 'destinationShow'])->name('destinations.show');

    Route::get('/event', [PublicController::class, 'events'])->name('events.index');
    Route::get('/event/{event}', [PublicController::class, 'eventShow'])->name('events.show');

    Route::get('/tenant', [PublicController::class, 'tenants'])->name('tenants.index');
});