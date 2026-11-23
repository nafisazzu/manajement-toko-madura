<?php

use App\Http\Controllers\Api\BarangController;
use App\Http\Controllers\Api\TransaksiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Task 03 — RESTful API Toko Madura (semua URL diawali /api)
|--------------------------------------------------------------------------
*/

// GET /api/barangs, POST /api/barangs, GET /api/barangs/{id},
// PUT/PATCH /api/barangs/{id}, DELETE /api/barangs/{id}
Route::apiResource('barangs', BarangController::class);

// Barang masuk / keluar
Route::get('/transaksis', [TransaksiController::class, 'index']);
Route::post('/barangs/{barang}/transaksis', [TransaksiController::class, 'store']);
Route::delete('/transaksis/{transaksi}', [TransaksiController::class, 'destroy']);
