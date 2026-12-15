<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\AssetController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Petugas\DashboardController as PetugasDashboardController;
use App\Http\Controllers\Peminjam\DashboardController as PeminjamDashboardController;
use App\Http\Controllers\Peminjam\PengajuanController;
use App\Http\Controllers\Admin\SirkulasiQrController;


Route::get('/', function () {
    return view('auth.login');
});

// Auth
Route::get('/login', [AuthController::class, 'create'])->name('login');
Route::post('/login', [AuthController::class, 'store']);
Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');

// Admin
Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

// Kategori (mendukung /admin/categories dan /admin/category)
Route::get('/admin/category', [CategoryController::class, 'index']);
Route::get('/admin/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/admin/categories/create', [CategoryController::class, 'create'])->name('categories.create');
Route::post('/admin/categories', [CategoryController::class, 'store'])->name('categories.store');
Route::get('/admin/categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
Route::put('/admin/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
Route::delete('/admin/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

// Data Aset (URL tetap /admin/asset..., nama route assets.*)
Route::get('/admin/asset', [AssetController::class, 'index'])->name('assets.index');
Route::get('/admin/asset/create', [AssetController::class, 'create'])->name('assets.create');
Route::post('/admin/asset', [AssetController::class, 'store'])->name('assets.store');
Route::get('/admin/asset/{asset}/edit', [AssetController::class, 'edit'])->name('assets.edit');
Route::put('/admin/asset/{asset}', [AssetController::class, 'update'])->name('assets.update');
Route::delete('/admin/asset/{asset}', [AssetController::class, 'destroy'])->name('assets.destroy');

Route::get('/admin/scan', [SirkulasiQrController::class, 'index'])->name('scan.index');

// Petugas
Route::get('/petugas/dashboard', [PetugasDashboardController::class, 'index'])->name('petugas.dashboard');

// Peminjam
Route::get('/peminjam/dashboard', [PeminjamDashboardController::class, 'index'])->name('peminjam.dashboard');
Route::get('/peminjam/pengajuan', [PengajuanController::class, 'index'])->name('peminjam.dashboard');