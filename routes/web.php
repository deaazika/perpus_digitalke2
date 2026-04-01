<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\UlasanController;
use App\Http\Controllers\PeminjamanController;

Route::get('/', function () {
    return view('/login');
});


// ================= LOGIN =================
Route::get('/login', [LoginController::class, 'index']);
Route::post('/login', [LoginController::class, 'login']);
Route::get('/logout', [LoginController::class, 'logout']);


// ================= REGISTER =================
Route::get('/register', [LoginController::class, 'register']);
Route::post('/register', [LoginController::class, 'storeRegister']);


// ================= DASHBOARD =================
Route::get('/admin', [AdminController::class, 'dashboard']);
Route::get('/petugas', [PetugasController::class, 'dashboard']);
Route::get('/user', [UserController::class, 'dashboard']);


// ================= BUKU (CRUD) =================
Route::get('/buku', [BukuController::class, 'index']);
Route::get('/buku/tambah', [BukuController::class, 'create']);
Route::post('/buku/store', [BukuController::class, 'store']);
Route::get('/buku/edit/{id}', [BukuController::class, 'edit']);
Route::post('/buku/update/{id}', [BukuController::class, 'update']);
Route::get('/buku/hapus/{id}', [BukuController::class, 'destroy']);
Route::get('/buku/detail/{id}', [BukuController::class, 'detail']);


// ================= ULASAN =================
Route::post('/ulasan', [UlasanController::class, 'store']);
Route::post('/ulasan/balas/{id}', [UlasanController::class, 'balas']);


// ================= ADMIN =================
Route::post('/tambah-petugas', [AdminController::class, 'tambahPetugas']);
Route::post('/tambah-buku', [AdminController::class, 'tambahBuku']);

// peminjaman
Route::get('/peminjaman', [PeminjamanController::class, 'index']);
Route::get('/pinjam/{id}', [PeminjamanController::class, 'pinjam']);
Route::get('/kembali/{id}', [PeminjamanController::class, 'kembali']);

Route::get('/pinjam/{id}', [PeminjamanController::class, 'create']);
Route::post('/pinjam/store', [PeminjamanController::class, 'store']);

Route::post('/admin/balas-ulasan/{id}', [AdminController::class, 'balasUlasan']);

// ================= ADMIN FITUR TAMBAHAN =================
Route::get('/admin/ulasan', [AdminController::class, 'ulasan']);
Route::get('/admin/user-login', [AdminController::class, 'userLogin']);
Route::get('/admin/laporan', [AdminController::class, 'laporan']);
Route::get('/admin/laporan-bulanan', [AdminController::class, 'laporanBulanan']);