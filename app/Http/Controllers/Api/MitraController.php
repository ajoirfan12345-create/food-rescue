<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Mitra;
use Illuminate\Http\Request;

class MitraController extends Controller
{
    public function index()
    {
        $mitras = Mitra::where('is_active', true)->with('produks')->get();

        return response()->json([
            'status' => 'success',
            'data' => $mitras,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_toko' => 'required|string|max:255',
            'alamat' => 'nullable|string',
            'no_hp' => 'nullable|string|max:20',
            'is_active' => 'boolean',
        ]);

        $mitra = Mitra::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Mitra berhasil ditambahkan',
            'data' => $mitra,
        ], 201);
    }

    public function show($id)
    {
        $mitra = Mitra::with('produks')->find($id);

        if (!$mitra) {
            return response()->json(['status' => 'error', 'message' => 'Mitra tidak ditemukan'], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $mitra,
        ]);
    }
}