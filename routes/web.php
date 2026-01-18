<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\StokBahanController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes - SI-CEMIL
|--------------------------------------------------------------------------
*/

// --- ROUTE UMUM (Tanpa Login) ---
Route::get('/', function () {
    return view('landing');
})->name('landing');

// --- ROUTE AUTH (Login & Register) ---
Route::middleware(['guest'])->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Route Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// --- ROUTE PRIVATE (Harus Login) ---
Route::middleware(['auth'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Halaman Produk
    Route::prefix('produk')->name('produk.')->group(function() {
        Route::get('/', [ProdukController::class, 'index'])->name('index');
        Route::post('/simpan', [ProdukController::class, 'store'])->name('simpan');
        Route::post('/update/{id}', [ProdukController::class, 'update'])->name('update');
        Route::get('/hapus/{id}', [ProdukController::class, 'destroy'])->name('hapus');
    });

    // Halaman Pelanggan
    Route::prefix('pelanggan')->name('pelanggan.')->group(function() {
        Route::get('/', [PelangganController::class, 'index'])->name('index');
        Route::post('/simpan', [PelangganController::class, 'store'])->name('simpan');
        Route::post('/update/{id}', [PelangganController::class, 'update'])->name('update');
        Route::get('/hapus/{id}', [PelangganController::class, 'destroy'])->name('hapus');
    });

    // Halaman Transaksi (SUDAH DIPERBAIKI)
    Route::prefix('transaksi')->name('transaksi.')->group(function() {
        Route::get('/', [TransaksiController::class, 'index'])->name('index');
        Route::post('/simpan', [TransaksiController::class, 'store'])->name('simpan');
        Route::post('/update/{id}', [TransaksiController::class, 'update'])->name('update');
        Route::get('/hapus/{id}', [TransaksiController::class, 'destroy'])->name('hapus');
        
        // Route Cetak (Menghapus kata 'transaksi' tambahan agar tidak 404)
        Route::get('/cetak-semua', [TransaksiController::class, 'cetakSemua'])->name('cetakSemua');
        Route::get('/cetak/{id}', [TransaksiController::class, 'cetakSatuan'])->name('cetak');
    });

    // Halaman Stok Bahan
    Route::prefix('stok-bahan')->name('stok.')->group(function() {
        Route::get('/', [StokBahanController::class, 'index'])->name('index');
        Route::post('/simpan', [StokBahanController::class, 'store'])->name('simpan');
        Route::post('/update/{id}', [StokBahanController::class, 'update'])->name('update');
        Route::get('/hapus/{id}', [StokBahanController::class, 'destroy'])->name('hapus');
    });

});