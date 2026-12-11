<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Katalog Buku (Landing Page)
Route::get('/', [UserController::class, 'index'])->name('home');

// Autentikasi
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Role: USER
Route::middleware(['auth', 'role:user'])->prefix('user')->name('user.')->group(function () {
    Route::post('/pinjam/{buku_id}', [UserController::class, 'ajukanPinjam'])->name('pinjam');
    Route::post('/kembali/{id}', [UserController::class, 'ajukanKembali'])->name('kembali');
    Route::get('/riwayat', [UserController::class, 'riwayat'])->name('riwayat');
    Route::get('/cetak-bukti/{id}', [UserController::class, 'cetakBukti'])->name('cetak');

    Route::post('/ulasan', [UserController::class, 'storeUlasan'])->name('ulasan.store');
    Route::put('/ulasan/{id}', [UserController::class, 'updateUlasan'])->name('ulasan.update');
    Route::delete('/ulasan/{id}', [UserController::class, 'destroyUlasan'])->name('ulasan.destroy');
});

// Role: ADMIN
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::post('/kategori', [AdminController::class, 'storeKategori'])->name('kategori.store');
    Route::put('/kategori/{id}', [AdminController::class, 'updateKategori'])->name('kategori.update');
    Route::delete('/kategori/{id}', [AdminController::class, 'destroyKategori'])->name('kategori.destroy');

    Route::post('/buku', [AdminController::class, 'storeBuku'])->name('buku.store');
    Route::put('/buku/{id}', [AdminController::class, 'updateBuku'])->name('buku.update');
    Route::delete('/buku/{id}', [AdminController::class, 'destroyBuku'])->name('buku.destroy');
    Route::post('/buku/{id}/validasi', [AdminController::class, 'validasiBuku'])->name('buku.validasi');

    Route::post('/petugas', [AdminController::class, 'storePetugas'])->name('petugas.store');
    Route::put('/petugas/{id}', [AdminController::class, 'updatePetugas'])->name('petugas.update');
    Route::delete('/petugas/{id}', [AdminController::class, 'destroyPetugas'])->name('petugas.destroy');

    Route::put('/user/{id}', [AdminController::class, 'updateUser'])->name('user.update');
    Route::delete('/user/{id}', [AdminController::class, 'destroyUser'])->name('user.destroy');

    Route::post('/peminjaman/{id}/pinjam', [AdminController::class, 'konfirmasiPinjam'])->name('peminjaman.pinjam');
    Route::post('/peminjaman/{id}/kembali', [AdminController::class, 'konfirmasiKembali'])->name('peminjaman.kembali');

    Route::delete('/ulasan/{id}', [AdminController::class, 'destroyUlasan'])->name('ulasan.destroy');

    Route::get('/laporan/{jenis}', [AdminController::class, 'cetakLaporan'])->name('laporan');
});

// Role: PETUGAS
Route::middleware(['auth', 'role:petugas'])->prefix('petugas')->name('petugas.')->group(function () {
    Route::get('/dashboard', [PetugasController::class, 'dashboard'])->name('dashboard');

    Route::post('/buku', [PetugasController::class, 'storeBuku'])->name('buku.store');
    Route::put('/buku/{id}', [PetugasController::class, 'updateBuku'])->name('buku.update');
    Route::delete('/buku/{id}', [PetugasController::class, 'destroyBuku'])->name('buku.destroy');

    Route::post('/peminjaman/{id}/pinjam', [PetugasController::class, 'konfirmasiPinjam'])->name('peminjaman.pinjam');
    Route::post('/peminjaman/{id}/kembali', [PetugasController::class, 'konfirmasiKembali'])->name('peminjaman.kembali');

    Route::get('/laporan/{jenis}', [PetugasController::class, 'cetakLaporan'])->name('laporan');
});