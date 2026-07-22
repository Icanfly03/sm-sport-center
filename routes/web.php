<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KonfirmasiPembayaranController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReservasiController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

// ------------------------------------------------------------------
// Guest (belum login) — menggantikan login.php & register.php
// ------------------------------------------------------------------
Route::middleware('guest')->group(function () {
    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);

    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store']);
});

// ------------------------------------------------------------------
// Sudah login (Admin & Pelanggan) — 'autobatal' menggantikan peran
// cekLogin($pdo) di versi PHP native: dijalankan otomatis di SETIAP
// halaman pada grup ini, tanpa perlu cron job terpisah.
// ------------------------------------------------------------------
Route::middleware(['auth', 'autobatal'])->group(function () {
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('reservasi/ketersediaan', [ReservasiController::class, 'ketersediaan'])->name('reservasi.ketersediaan');
    Route::get('reservasi/buat', [ReservasiController::class, 'create'])->name('reservasi.create');
    Route::post('reservasi', [ReservasiController::class, 'store'])->name('reservasi.store');
    Route::get('reservasi/{reservasi}/ubah', [ReservasiController::class, 'edit'])->name('reservasi.edit');
    Route::put('reservasi/{reservasi}', [ReservasiController::class, 'update'])->name('reservasi.update');
    Route::delete('reservasi/{reservasi}', [ReservasiController::class, 'destroy'])->name('reservasi.destroy');

    // Khusus Admin — dilindungi middleware 'admin' (menggantikan pengecekan
    // role manual di awal laporan.php & konfirmasi_pembayaran.php).
    Route::middleware('admin')->group(function () {
        Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::post('reservasi/{reservasi}/konfirmasi', KonfirmasiPembayaranController::class)->name('reservasi.konfirmasi');
    });
});
