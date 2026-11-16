<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Petugas\DashboardController as PetugasDashboardController;
use App\Http\Controllers\Peminjam\DashboardController as PeminjamDashboardController;


Route::get('/', function () {
    return view('auth.login');
});


//Auth
Route::get('/login', [AuthController::class, 'create'])->name('login');
Route::post('/login', [AuthController::class, 'store']);
Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');

//Admin
Route::get('/admin/dashboard', [AdminDashboardController::class, 'index']);

//Petugas
Route::get('/petugas/dashboard', [PetugasDashboardController::class, 'index']);

//Peminjam
Route::get('/peminjam/dashboard', [PeminjamDashboardController::class, 'index']);
