<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\AuthController;

use App\Http\Controllers\UserAuthController;

// Halaman Depan (Portal)
Route::get('/', [UserAuthController::class, 'showPortal'])->name('portal');

// Auth Routes for User
Route::get('/login', [UserAuthController::class, 'showLogin'])->name('login');
Route::post('/login', [UserAuthController::class, 'login']);
Route::get('/register', [UserAuthController::class, 'showRegister'])->name('register');
Route::post('/register', [UserAuthController::class, 'register']);
Route::post('/user/logout', [UserAuthController::class, 'logout'])->name('user.logout');

// Auth Routes for Admin
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman Reservasi (dilindungi Auth)
Route::middleware(['auth'])->group(function () {
    Route::get('/home', function () {
        return view('index');
    })->name('home');

    // Route untuk submit reservasi dari pelanggan
    Route::post('/reservasi', [ReservationController::class, 'store']);
});

// Route untuk cek status pesanan
Route::get('/cek-status', [ReservationController::class, 'cekStatus'])->name('cek_status');
Route::post('/cek-status', [ReservationController::class, 'cekStatusPost'])->name('cek_status.post');

// Grup Admin (Protected by Auth and Role Admin)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    // Menampilkan Dashboard dengan data reservasi
    Route::get('/dashboard', [ReservationController::class, 'index'])->name('admin.dashboard');

    // Route CRUD untuk pesanan
    Route::patch('/pesanan/{id}/finish', [ReservationController::class, 'markAsFinished']);
    Route::get('/pesanan/{id}/edit', [ReservationController::class, 'edit']);
    Route::put('/pesanan/{id}', [ReservationController::class, 'update']);
    Route::delete('/pesanan/{id}', [ReservationController::class, 'destroy']);

    Route::get('/pelanggan', [ReservationController::class, 'pelanggan'])->name('admin.pelanggan');

    Route::get('/pesanan', [ReservationController::class, 'pesananMasuk'])->name('admin.pesanan');
});
