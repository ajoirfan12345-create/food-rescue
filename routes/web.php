<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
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

    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::get('/admin/transaksi', function () {
        return view('admin.transaksi');
    })->name('admin.transaksi');

    Route::get('/admin/laporan', function () {
        return view('admin.laporan');
    })->name('admin.laporan');
});