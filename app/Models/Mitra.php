<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mitra extends Model
{
    use HasFactory;

    protected $fillable = ['nama_toko', 'alamat', 'no_hp', 'is_active'];

    public function produks()
    {
        return $this->hasMany(Produk::class);
    }
}   