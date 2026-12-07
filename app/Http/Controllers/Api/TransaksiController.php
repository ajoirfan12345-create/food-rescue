<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksis = Transaksi::with(['user', 'produk.mitra'])
            ->latest()
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $transaksis,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'produk_id' => 'required|exists:produks,id_produk',
            'jumlah_kg' => 'required|integer|min:1',
        ]);

        $produk = Produk::findOrFail($validated['produk_id']);

        if ($produk->stok < $validated['jumlah_kg']) {
            return response()->json([
                'status' => 'error',
                'message' => 'Stok pakan tidak mencukupi',
            ], 400);
        }

        $transaksi = Transaksi::create([
            'kode_pesanan' => 'FR-' . strtoupper(Str::random(6)),
            'user_id' => $validated['user_id'],
            'produk_id' => $produk->id_produk,
            'jumlah_kg' => $validated['jumlah_kg'],
            'total_harga' => $produk->harga * $validated['jumlah_kg'],
            'status' => 'menunggu',
        ]);

        $produk->decrement('stok', $validated['jumlah_kg']);

        return response()->json([
            'status' => 'success',
            'message' => 'Pesanan berhasil dibuat, silakan ambil dan bayar di lokasi mitra',
            'data' => $transaksi->load(['user', 'produk.mitra']),
        ], 201);
    }

    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:menunggu,siap_diambil,selesai,dibatalkan',
        ]);

        $transaksi = Transaksi::findOrFail($id);
        $transaksi->update(['status' => $validated['status']]);

        return response()->json([
            'status' => 'success',
            'message' => 'Status pesanan diperbarui',
            'data' => $transaksi,
        ]);
    }
}