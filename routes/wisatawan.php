<?php

use App\Http\Controllers\PublicController;
use App\Http\Controllers\RentalController;
use App\Http\Controllers\Wisatawan\RentalOrderController;
use Illuminate\Support\Facades\Route;

// Halaman publik: bisa dibuka tanpa login
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/wisata', [PublicController::class, 'destinations'])->name('destinations.index');
Route::get('/wisata/{destination}', [PublicController::class, 'destinationShow'])->name('destinations.show');
Route::get('/event', [PublicController::class, 'events'])->name('events.index');
Route::get('/event/{event}', [PublicController::class, 'eventShow'])->name('events.show');
Route::get('/tenant', [PublicController::class, 'tenants'])->name('tenants.index');
Route::get('/sewa', [RentalController::class, 'index'])->name('rentals.index');
Route::get('/sewa/{rental}', [RentalController::class, 'show'])->name('rentals.show')->whereNumber('rental');

// Khusus wisatawan yang sudah login
Route::middleware(['auth', 'role:wisatawan'])->group(function () {
    // keranjang, itinerary, dan booking tiket ditambahkan di sini

    Route::post('/sewa/{rental}/pesan', [RentalOrderController::class, 'store'])->name('rentals.order');
    Route::get('/sewa-saya', [RentalOrderController::class, 'index'])->name('rentals.mine');
    Route::get('/sewa-saya/{order}/bayar', [RentalOrderController::class, 'payment'])->name('rentals.payment');
    Route::post('/sewa-saya/{order}/bayar', [RentalOrderController::class, 'confirmPayment'])->name('rentals.payment.confirm');
    Route::patch('/sewa-saya/{order}/batal', [RentalOrderController::class, 'cancel'])->name('rentals.cancel');
});