<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthAdminController;
use App\Http\Controllers\PelangganController;
use Illuminate\Support\Facades\Route;

/* === PORTAL AWAL (2 AKTOR) === */
Route::get('/', [PelangganController::class, 'portal'])->name('portal');

/* === AKTOR 1: PELANGGAN (AKSES PUBLIK TANPA LOGIN) === */
Route::get('/beranda', [PelangganController::class, 'beranda'])->name('pelanggan.beranda');
Route::get('/produk/{id?}', [PelangganController::class, 'detail'])->name('pelanggan.detail');
Route::post('/keranjang/tambah', [PelangganController::class, 'tambahKeranjang'])->name('pelanggan.keranjang.tambah');
Route::get('/keranjang', [PelangganController::class, 'keranjang'])->name('pelanggan.keranjang');
Route::post('/keranjang/hapus/{index}', [PelangganController::class, 'hapusKeranjang'])->name('pelanggan.keranjang.hapus');
Route::post('/checkout', [PelangganController::class, 'checkout'])->name('pelanggan.checkout');
Route::get('/lacak', [PelangganController::class, 'lacak'])->name('pelanggan.lacak');

/* === AUTENTIKASI ADMIN === */
Route::get('/admin/login', [AuthAdminController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthAdminController::class, 'login'])->name('admin.login.proses');
Route::post('/admin/logout', [AuthAdminController::class, 'logout'])->name('admin.logout');

/* === AKTOR 2: ADMIN FLORIST (HAK AKSES PRIVAT VIA MIDDLEWARE) === */
Route::prefix('admin')->middleware(['cek.admin'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    Route::get('/pesanan', [AdminController::class, 'pesanan'])->name('admin.pesanan');
    Route::post('/pesanan/{kode}/status', [AdminController::class, 'updateStatusPesanan'])->name('admin.pesanan.status');
    Route::post('/pesanan/{kode}/hapus', [AdminController::class, 'hapusPesanan'])->name('admin.pesanan.hapus');

    Route::get('/produk', [AdminController::class, 'produk'])->name('admin.produk');
    Route::post('/produk', [AdminController::class, 'tambahProduk'])->name('admin.produk.tambah');
    Route::post('/produk/{id}/update', [AdminController::class, 'updateProduk'])->name('admin.produk.update');
    Route::post('/produk/{id}/hapus', [AdminController::class, 'hapusProduk'])->name('admin.produk.hapus');
});