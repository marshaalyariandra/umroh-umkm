<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicUmrohController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicUmrohController::class, 'index'])->name('home');
Route::get('/paket/{slug}', [PublicUmrohController::class, 'showPackage'])->name('packages.show');
Route::post('/aspirasi', [PublicUmrohController::class, 'submitFeedback'])->name('feedback.store');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::post('/paket/{slug}/daftar', [PublicUmrohController::class, 'registerPackage'])->name('packages.register');
    Route::post('/oleh-oleh/pesan', [PublicUmrohController::class, 'orderSouvenir'])->name('orders.store');
    Route::get('/pesanan-saya', [PublicUmrohController::class, 'myBookings'])->name('bookings.index');
    Route::post('/pesanan-saya/pendaftaran/{id}/batal', [PublicUmrohController::class, 'cancelRegistration'])->name('registrations.cancel');
    Route::post('/pesanan-saya/order/{id}/batal', [PublicUmrohController::class, 'cancelOrder'])->name('orders.cancel');
});