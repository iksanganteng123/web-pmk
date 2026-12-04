<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DataUmkmController;
use App\Http\Controllers\DataKelurahanController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PengaturanController;

// Halaman awal
Route::redirect('/', '/login');

// Pengguna yang belum login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');
});

// Semua pengguna yang sudah login
Route::middleware('auth')->group(function () {

    // Logout untuk semua role
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Dashboard untuk Ketua dan Staf
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Arsip UMKM: Ketua hanya melihat
    Route::get('/data-umkm', [DataUmkmController::class, 'index'])
        ->name('data-umkm.index');

    // Arsip UMKM: hanya Staf yang melakukan CRUD
    Route::middleware('role:Staf PMK')->group(function () {
        Route::post('/data-umkm', [DataUmkmController::class, 'store'])
            ->name('data-umkm.store');

        Route::put('/data-umkm/{id}', [DataUmkmController::class, 'update'])
            ->name('data-umkm.update');

        Route::delete('/data-umkm/{id}', [DataUmkmController::class, 'destroy'])
            ->name('data-umkm.destroy');
    });

    // Monitoring untuk Ketua dan Staf
    Route::get('/data-kelurahan', [DataKelurahanController::class, 'index'])
        ->name('data-kelurahan.index');

    // Laporan untuk Ketua dan Staf
    Route::get('/laporan', [LaporanController::class, 'index'])
        ->name('laporan.index');

    // Download PDF untuk Ketua dan Staf
    Route::get('/laporan/download-pdf', [LaporanController::class, 'downloadPdf'])
        ->name('laporan.download-pdf');

    // Pengaturan: hanya Ketua PMK
    Route::middleware('role:Ketua PMK')->group(function () {

        Route::get('/pengaturan', [PengaturanController::class, 'index'])
            ->name('pengaturan.index');

        Route::post('/pengaturan/pengguna', [PengaturanController::class, 'store'])
            ->name('pengaturan.pengguna.store');

        Route::put('/pengaturan/pengguna/{id_user}', [PengaturanController::class, 'update'])
            ->name('pengaturan.pengguna.update');

        Route::put('/pengaturan/pengguna/{id_user}/status', [PengaturanController::class, 'toggleStatus'])
            ->name('pengaturan.pengguna.status');

        Route::put('/pengaturan/target/{id_kelurahan}', [PengaturanController::class, 'updateTarget'])
            ->name('pengaturan.target.update');

        Route::put('/pengaturan/format-laporan', [PengaturanController::class, 'updateFormatLaporan'])
            ->name('pengaturan.format-laporan.update');
    });
});
