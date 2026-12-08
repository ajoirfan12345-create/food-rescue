<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    protected $table = 'produks';
    protected $primaryKey = 'id_produk';

    protected $fillable = [
        'id_admin',
        'id_kategori',
        'nama_produk',
        'deskripsi',
        'harga',
        'stok',
        'gambar',
        'link_eksternal',
        'mitra_id',
        'harga_normal',
        'mulai_pengambilan',
        'batas_pengambilan',
        'is_active',
    ];

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'id_admin', 'id_admin');
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    public function mitra()
    {
        return $this->belongsTo(Mitra::class);
    }

    public function transaksis()
    {
        return $this->hasMany(Transaksi::class, 'produk_id', 'id_produk');
    }

    /**
     * Mengembalikan array path gambar mentah (baik dari JSON array maupun string tunggal).
     */
    public function getDaftarGambarAttribute(): array
    {
        $raw = $this->gambar;

        if (is_array($raw)) {
            return array_values(array_filter($raw));
        }

        if (is_string($raw) && str_starts_with(trim($raw), '[')) {
            $decoded = json_decode($raw, true);
            return is_array($decoded) ? array_values(array_filter($decoded)) : [];
        }

        return $raw ? [$raw] : [];
    }

    /**
     * Mengembalikan array URL lengkap siap pakai untuk galeri foto.
     */
    public function getDaftarGambarUrlsAttribute(): array
    {
        $paths = $this->daftar_gambar;

        if (empty($paths)) {
            return [asset('images/potongan-sayur.jpg')];
        }

        return array_map(function ($path) {
            if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
                return $path;
            }

            return str_starts_with($path, 'produk/')
                ? asset('storage/' . $path)
                : asset('images/' . $path);
        }, $paths);
    }

    /**
     * Mengembalikan URL foto pertama sebagai foto utama di katalog, beranda, dan tabel admin.
     */
    public function getFotoUtamaUrlAttribute(): string
    {
        return $this->daftar_gambar_urls[0] ?? asset('images/potongan-sayur.jpg');
    }
}