<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Middleware\IsAdmin;
use App\Models\Kategori;
use App\Models\Mitra;
use App\Models\Produk;
use App\Models\Transaksi;

// Halaman Publik
Route::get('/', function () {
    $produks = Produk::with(['kategori', 'mitra'])
        ->where('is_active', true)
        ->latest('id_produk')
        ->get();

    $totalKgDiselamatkan = Transaksi::where('status', '!=', 'dibatalkan')->sum('jumlah_kg');
    $totalMitra = Mitra::where('is_active', true)->count();

    return view('beranda', compact('produks', 'totalKgDiselamatkan', 'totalMitra'));
});

Route::get('/katalog', function () {
    $produks = Produk::with(['kategori', 'mitra'])
        ->where('is_active', true)
        ->latest('id_produk')
        ->get();

    $kategoris = Kategori::orderBy('nama_kategori')->get();

    return view('katalog', compact('produks', 'kategoris'));
});

Route::get('/produk/{slug?}', function ($slug = null) {
    $produk = null;

    if ($slug) {
        $produk = Produk::with(['kategori', 'mitra'])
            ->where('id_produk', $slug)
            ->first();

        if (!$produk) {
            $produk = Produk::with(['kategori', 'mitra'])
                ->where('is_active', true)
                ->get()
                ->first(function ($item) use ($slug) {
                    return \Illuminate\Support\Str::slug($item->nama_produk) === $slug;
                });
        }
    }

    return view('detail', ['slug' => $slug, 'produk' => $produk]);
});

// Login & Logout Admin
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman Khusus Admin
Route::middleware(['auth', IsAdmin::class])->group(function () {
    Route::redirect('/admin', '/admin/dashboard');

    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/transaksi', [AdminController::class, 'transaksi'])->name('admin.transaksi');
    Route::get('/admin/laporan', [AdminController::class, 'laporan'])->name('admin.laporan');

    Route::get('/admin/pengguna', [AdminController::class, 'pengguna'])->name('admin.pengguna');
    Route::delete('/admin/pengguna/{id}', [AdminController::class, 'destroyPengguna'])->name('admin.pengguna.destroy');
    Route::delete('/admin/mitra/{id}', [AdminController::class, 'destroyMitra'])->name('admin.mitra.destroy');

    Route::get('/admin/produk', [AdminController::class, 'produk'])->name('admin.produk.index');
    Route::get('/admin/produk/tambah', [AdminController::class, 'createProduk'])->name('admin.produk.create');
    Route::post('/admin/produk/simpan', [AdminController::class, 'storeProduk'])->name('admin.produk.store');
    Route::get('/admin/produk/{id}/edit', [AdminController::class, 'editProduk'])->name('admin.produk.edit');
    Route::put('/admin/produk/{id}', [AdminController::class, 'updateProduk'])->name('admin.produk.update');
    Route::delete('/admin/produk/{id}', [AdminController::class, 'destroyProduk'])->name('admin.produk.destroy');
});
