<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return redirect()->route('login');
});

// ============================================================
// AUTHENTICATION ROUTES
// ============================================================
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ============================================================
// ADMIN ROUTES (Dilindungi oleh middleware auth & role:admin)
// ============================================================
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        
        // Dashboard Admin
        Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

        // CRUD Siswa
        Route::resource('siswa', \App\Http\Controllers\Admin\SiswaController::class)->except(['show']);
        
        // Manage Tagihan
        Route::resource('tagihan', \App\Http\Controllers\Admin\TagihanController::class)->only(['index', 'create', 'store', 'destroy']);

        // Verifikasi Pembayaran
        Route::get('/pembayaran', [\App\Http\Controllers\Admin\PembayaranController::class, 'index'])->name('pembayaran.index');
        Route::post('/pembayaran/{id}/verify', [\App\Http\Controllers\Admin\PembayaranController::class, 'verify'])->name('pembayaran.verify');
        
        // Pencarian Sequential Search
        Route::get('/search', [\App\Http\Controllers\Admin\SearchController::class, 'index'])->name('search.index');

        // Rekap & Laporan
        Route::get('/laporan', [\App\Http\Controllers\Admin\LaporanController::class, 'index'])->name('laporan.index');
        Route::post('/laporan', [\App\Http\Controllers\Admin\LaporanController::class, 'store'])->name('laporan.store');
        Route::get('/laporan/{id}/pdf', [\App\Http\Controllers\Admin\LaporanController::class, 'cetakPdf'])->name('laporan.pdf');
    });

// ============================================================
// ORANG TUA ROUTES (Dilindungi oleh middleware auth & role:orang_tua)
// ============================================================
Route::middleware(['auth', 'role:orang_tua'])
    ->prefix('orangtua')
    ->name('orangtua.')
    ->group(function () {
        
        // Dashboard Orang Tua
        Route::get('/dashboard', [\App\Http\Controllers\OrangTua\DashboardController::class, 'index'])->name('dashboard');

        // Tagihan dan Pembayaran
        Route::get('/tagihan', [\App\Http\Controllers\OrangTua\TagihanController::class, 'index'])->name('tagihan.index');
        Route::get('/tagihan/{id}/bayar', [\App\Http\Controllers\OrangTua\TagihanController::class, 'bayar'])->name('tagihan.bayar');
        Route::post('/tagihan/{id}/bayar', [\App\Http\Controllers\OrangTua\TagihanController::class, 'prosesBayar'])->name('tagihan.prosesBayar');
        
        // Riwayat Pembayaran
        Route::get('/riwayat', [\App\Http\Controllers\OrangTua\RiwayatController::class, 'index'])->name('riwayat.index');
    });
