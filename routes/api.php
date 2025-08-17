<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\TransaksiController;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/produk', [ProdukController::class, 'index']);
Route::post('/produk', [ProdukController::class, 'store']);
Route::get('/produk/{id}', [ProdukController::class, 'show']);
Route::patch('/produk/{id}/tambah-stok', [ProdukController::class, 'tambahStok']);
Route::delete('/produk/{id}', [ProdukController::class,'destroy']);

Route::post('/transaksi', [TransaksiController::class, 'store']);
Route::get('/transaksi/laporan', [TransaksiController::class, 'laporan']);
Route::get('/transaksi/keuntungan/{id}', [TransaksiController::class, 'keuntunganPerProduk']);
