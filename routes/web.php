<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;

// Halaman Login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

// Halaman setelah login
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/', [DashboardController::class, 'index']);
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // CRUD Kategori
    Route::resource('categories', CategoryController::class)->except(['show']);

    // CRUD Produk
    Route::resource('products', ProductController::class)->except(['show']);

    // Barang Masuk
    Route::get('/barang-masuk', [TransaksiController::class, 'barangMasuk']);
    Route::post('/barang-masuk', [TransaksiController::class, 'storeBarangMasuk']);

    // Barang Keluar
    Route::get('/barang-keluar', [TransaksiController::class, 'barangKeluar']);
    Route::post('/barang-keluar', [TransaksiController::class, 'storeBarangKeluar']);

    // Riwayat Transaksi
    Route::get('/riwayat-transaksi', [TransaksiController::class, 'riwayat']);

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

});