<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\DashboardController;

// ==================================================
// RUTE PUBLIK
// ==================================================

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::get('/buku/{id}', [HomeController::class, 'show'])
    ->name('buku.publik.show');


// ==================================================
// RUTE AUTENTIKASI (GUEST)
// ==================================================

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLoginForm'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

    Route::get('/register', [AuthController::class, 'showRegisterForm'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.process');

});


// ==================================================
// RUTE PENGGUNA YANG SUDAH LOGIN
// ==================================================

Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});


// ==================================================
// RUTE ADMIN (hanya role admin)
// URL: /admin/dashboard, /admin/buku, dst.
// ==================================================

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // CRUD Buku (dengan upload sampul)
        Route::resource('buku', BukuController::class);

        // CRUD Anggota
        Route::resource('anggota', AnggotaController::class)
            ->parameters(['anggota' => 'anggota']);

        // Peminjaman & pengembalian
        Route::resource('peminjaman', PeminjamanController::class);
        Route::put('/peminjaman/{peminjaman}/kembali', [PeminjamanController::class, 'kembali'])
            ->name('peminjaman.kembali');

    });