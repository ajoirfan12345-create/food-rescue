<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Admin;
use App\Models\Kategori;
use App\Models\Produk;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat akun Admin untuk Login Web (Tabel users)
        User::firstOrCreate(
            ['email' => 'yunus@Gmail.com'],
            [
                'name' => 'yunus',
                'password' => Hash::make('yunus123'),
                'role' => 'admin',
            ]
        );

        // 2. Buat akun Admin awal bawaan struktur lama
        $admin = Admin::firstOrCreate(
            ['username_admin' => 'admin'],
            ['password' => Hash::make('admin123')]
        );

        // 3. Buat beberapa Kategori Food Rescue
        $roti = Kategori::firstOrCreate(['nama_kategori' => 'Roti & Kue']);
        $makananBerat = Kategori::firstOrCreate(['nama_kategori' => 'Makanan Berat']);
        $minuman = Kategori::firstOrCreate(['nama_kategori' => 'Minuman']);

        // 4. Buat contoh Produk
        Produk::firstOrCreate(
            ['nama_produk' => 'Paket Roti Croissant & Donat'],
            [
                'id_admin' => $admin->id_admin,
                'id_kategori' => $roti->id_kategori,
                'deskripsi' => 'Paket hemat roti produksi hari ini, kondisi masih sangat layak konsumsi. Ambil sendiri di toko.',
                'harga' => 15000,
                'stok' => 5,
                'gambar' => 'roti-paket.jpg',
                'link_eksternal' => 'https://play.google.com/store',
            ]
        );

        Produk::firstOrCreate(
            ['nama_produk' => 'Nasi Box Ayam Bakar'],
            [
                'id_admin' => $admin->id_admin,
                'id_kategori' => $makananBerat->id_kategori,
                'deskripsi' => 'Sisa katering harian belum tersentuh, kemasan rapi. Pembayaran tunai di lokasi pickup.',
                'harga' => 12000,
                'stok' => 8,
                'gambar' => 'nasi-ayam.jpg',
                'link_eksternal' => 'https://play.google.com/store',
            ]
        );
    }
}