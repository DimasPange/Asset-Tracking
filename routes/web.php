<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\AssetController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\PengajuanController as AdminPengajuanController;
use App\Http\Controllers\Admin\SirkulasiQrController;
use App\Http\Controllers\Petugas\DashboardController as PetugasDashboardController;
use App\Http\Controllers\Peminjam\DashboardController as PeminjamDashboardController;
use App\Http\Controllers\Peminjam\PengajuanController as PeminjamPengajuanController;
use App\Http\Controllers\Admin\DendaController as AdminDendaController;
use App\Http\Controllers\Admin\PengembalianController as AdminPengembalianController;
use App\Http\Controllers\Admin\RekapController;
use App\Http\Controllers\Admin\PenggunaController;

Route::get('/', function () {
    return view('auth.login');
});

// Auth
Route::get('/login', [AuthController::class, 'create'])->name('login');
Route::post('/login', [AuthController::class, 'store']);

Route::middleware(['auth'])->group(function () {
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');

    // Admin
    Route::prefix('admin')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

        // Kategori cuk
        Route::get('/category', [CategoryController::class, 'index']);
        Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
        Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
        Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
        Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

        // Data Aset suuuuuuu
        Route::get('/asset', [AssetController::class, 'index'])->name('assets.index');
        Route::get('/asset/create', [AssetController::class, 'create'])->name('assets.create');
        Route::post('/asset', [AssetController::class, 'store'])->name('assets.store');
        Route::get('/asset/{asset}/edit', [AssetController::class, 'edit'])->name('assets.edit');
        Route::put('/asset/{asset}', [AssetController::class, 'update'])->name('assets.update');
        Route::delete('/asset/{asset}', [AssetController::class, 'destroy'])->name('assets.destroy');

        // Pengajuan & Verifikasi
        Route::get('/pengajuan', [AdminPengajuanController::class, 'index'])->name('admin.pengajuan.index');
        Route::patch('/pengajuan/{loan}/status', [AdminPengajuanController::class, 'updateStatus'])->name('admin.pengajuan.status');


        Route::get('/scan', [SirkulasiQrController::class, 'index'])->name('scan.index');
        //pengembaliann
        Route::get('/pengembalian', [AdminPengembalianController::class, 'index'])->name('admin.pengembalian.index');
        Route::post('/pengembalian/{loan}', [AdminPengembalianController::class, 'store'])->name('admin.pengembalian.store');
        //dendo
        Route::get('/denda', [AdminDendaController::class, 'index'])->name('admin.denda.index');
        Route::patch('/denda/{fine}', [AdminDendaController::class, 'update'])->name('admin.denda.update');

        //rekap
        Route::get('/rekap', [RekapController::class, 'index'])->name('admin.rekap.index');

        //user
        Route::get('/pengguna', [PenggunaController::class, 'index'])->name('admin.pengguna.index');
        Route::post('/pengguna', [PenggunaController::class, 'store'])->name('admin.pengguna.store');
        Route::put('/pengguna/{user}', [PenggunaController::class, 'update'])->name('admin.pengguna.update');
        Route::delete('/pengguna/{user}', [PenggunaController::class, 'destroy'])->name('admin.pengguna.destroy');
    });

    // Petugas
    Route::prefix('petugas')->group(function () {
        Route::get('/dashboard', [PetugasDashboardController::class, 'index'])->name('petugas.dashboard');
    });

    // Peminjam
    Route::prefix('peminjam')->name('peminjam.')->group(function () {
        Route::get('/dashboard', [PeminjamDashboardController::class, 'index'])->name('dashboard');
        Route::get('/ajukan', [PeminjamPengajuanController::class, 'create'])->name('pengajuan.create');
        Route::post('/item', [PeminjamPengajuanController::class, 'addAsset'])->name('pengajuan.item.add');
        Route::delete('/item/{assetId}', [PeminjamPengajuanController::class, 'removeAsset'])->name('pengajuan.item.remove');
        Route::post('/pengajuan', [PeminjamPengajuanController::class, 'store'])->name('pengajuan.store');
    });
});