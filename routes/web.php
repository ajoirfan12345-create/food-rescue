<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Middleware\IsAdmin;

// Halaman Publik (Bisa diakses semua pengunjung)
Route::get('/', function () {
    return view('beranda');
});

Route::get('/katalog', function () {
    return view('katalog');
});

// Halaman Login & Logout Admin
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman Khusus Admin (Terkunci oleh login & role admin)
Route::middleware(['auth', IsAdmin::class])->group(function () {
    Route::redirect('/admin', '/admin/dashboard');

    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/transaksi', [AdminController::class, 'transaksi'])->name('admin.transaksi');
    Route::get('/admin/laporan', [AdminController::class, 'laporan'])->name('admin.laporan');
});

Route::get('/admin/pengguna', function () {
    return view('admin.pengguna');
});

Route::get('/admin/produk/tambah', function () {
    return view('admin.tambah-produk');
});

Route::get('/admin/produk/{id}/edit', function ($id) {
    return view('admin.produk-edit', ['productId' => $id]);
})->name('admin.produk.edit');

Route::get('/admin/produk', function () {
    return view('admin.produk');
});