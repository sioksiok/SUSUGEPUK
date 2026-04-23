<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\PenjualanHarianController;
use App\Http\Controllers\ManajemenStokController;
use App\Http\Controllers\MappingGerobakController;
use Illuminate\Support\Facades\Route;

// ================= AUTH =================
Route::get('/', [AuthController::class, 'showLogin']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ================= DASHBOARD =================
Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

// ================= PENJUALAN =================
Route::get('/penjualan-harian', [PenjualanHarianController::class, 'index'])->name('penjualan.harian');

// ================= FORM PENJUALAN =================
Route::get('/form-penjualan', [PenjualanController::class, 'create'])->name('form.penjualan');
Route::post('/form-penjualan', [PenjualanController::class, 'store'])->name('form.penjualan.store');

// ================= MANAJEMEN STOK =================
Route::get('/manajemen-stok', [ManajemenStokController::class, 'index'])->name('manajemen.stok');
Route::post('/manajemen-stok/stok-masuk', [ManajemenStokController::class, 'stokMasuk'])->name('manajemen.stok.masuk');
Route::post('/manajemen-stok/stok-keluar', [ManajemenStokController::class, 'stokKeluar'])->name('manajemen.stok.keluar');

// ================= EDIT & DELETE =================
Route::get('/manajemen-stok/{id}/edit', [ManajemenStokController::class, 'edit'])->name('manajemen.stok.edit');
Route::post('/manajemen-stok/{id}/update', [ManajemenStokController::class, 'update'])->name('manajemen.stok.update');
Route::delete('/manajemen-stok/{id}', [ManajemenStokController::class, 'destroy'])->name('manajemen.stok.delete');

// ================= RIWAYAT =================
Route::get('/riwayat-stok-masuk', [ManajemenStokController::class, 'riwayatMasuk'])->name('riwayat.stok.masuk');
Route::get('/riwayat-stok-keluar', [ManajemenStokController::class, 'riwayatKeluar'])->name('riwayat.stok.keluar');

// ================= MAPPING =================
Route::get('/mapping-gerobak', [MappingGerobakController::class, 'index'])->name('mapping.gerobak');
