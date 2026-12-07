<?php

use Illuminate\Http\Request;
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

Route::get('/produk/{slug?}', function ($slug = 'wortel-afkir') {
    return view('detail', ['slug' => $slug]);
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

    Route::get('/admin/pengguna', function () {
        return view('admin.pengguna');
    });

    Route::get('/admin/produk', function () {
        return view('admin.produk');
    });

Route::get('/admin/produk/{id}/edit', function ($id) {
    return view('admin.produk-edit', ['productId' => $id]);
})->name('admin.produk.edit');

Route::get('/admin/produk', function () {
    return view('admin.produk');
    Route::get('/admin/produk/tambah', function () {
        return view('admin.tambah-produk');
    });

    Route::post('/admin/produk/simpan', function (Request $request) {
        $stok = (int) $request->input('stok_kg', 0);
        $aktif = $request->has('is_active');

        $status = !$aktif ? 'Tidak tayang' : ($stok <= 5 ? 'Hampir Habis' : 'Aktif');
        $filter = !$aktif ? 'Tidak tayang' : ($stok <= 5 ? 'Stok menipis' : 'Aktif');
        $cls    = !$aktif ? 'off' : ($stok <= 5 ? 'menunggu' : 'selesai');

        $produkBaru = [
            'nama'     => $request->input('nama_produk'),
            'toko'     => $request->input('nama_toko'),
            'kategori' => $request->input('kategori'),
            'harga'    => 'Rp ' . number_format((int) $request->input('harga_diskon', 0), 0, ',', '.'),
            'stok'     => $stok . ' Kg',
            'stokCls'  => $stok <= 5 && $stok > 0 ? 'stok-warn' : '',
            'status'   => $status,
            'filter'   => $filter,
            'cls'      => $cls,
            'gambar'   => 'wortel.jpg',
        ];

        return redirect('/admin/produk')
            ->with('success', 'Produk "' . $produkBaru['nama'] . '" berhasil disimpan!')
            ->with('produk_baru', $produkBaru);
    });
});