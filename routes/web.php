<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\BarangController;

Route::get('/', function () {
    return view('dashboard');
});

Route::get('/dashboard', function () {
    return view('dashboard');
});

// Produk
Route::get('/produk', [BarangController::class, 'index']);
Route::get('/produk/tambah', [BarangController::class, 'create']);
Route::post('/produk', [BarangController::class, 'store']);

// Barang Masuk
Route::get('/barang-masuk', [TransaksiController::class, 'barangMasuk']);
Route::post('/barang-masuk', [TransaksiController::class, 'storeBarangMasuk']);

// Barang Keluar
Route::get('/barang-keluar', [TransaksiController::class, 'barangKeluar']);
Route::post('/barang-keluar', [TransaksiController::class, 'storeBarangKeluar']);

// Riwayat Transaksi
Route::get('/riwayat-transaksi', [TransaksiController::class, 'riwayat']);