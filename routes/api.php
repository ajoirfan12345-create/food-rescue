<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProdukController;
use App\Http\Controllers\Api\KategoriController;
use App\Http\Controllers\Api\MitraController;
use App\Http\Controllers\Api\TransaksiController;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Endpoint API Food Rescue untuk Mobile
Route::apiResource('/produks', ProdukController::class);
Route::get('/kategoris', [KategoriController::class, 'index']);
Route::get('/kategoris/{id}', [KategoriController::class, 'show']);

Route::get('/mitras', [MitraController::class, 'index']);
Route::post('/mitras', [MitraController::class, 'store']);
Route::get('/mitras/{id}', [MitraController::class, 'show']);

Route::get('/transaksis', [TransaksiController::class, 'index']);
Route::post('/transaksis', [TransaksiController::class, 'store']);
Route::patch('/transaksis/{id}/status', [TransaksiController::class, 'updateStatus']);