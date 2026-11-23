<?php

use App\Http\Controllers\BarangController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Sprint 08 — Routing ke Controller
|--------------------------------------------------------------------------
| Week 9: logika CRUD ditulis di closure route.
| Week 10: route hanya mengarahkan request ke method Controller.
*/

Route::redirect('/', '/barang');

// Route::resource membuat 7 route CRUD sekaligus:
// GET barang (index), GET barang/create (create), POST barang (store),
// GET barang/{barang} (show), GET barang/{barang}/edit (edit),
// PUT/PATCH barang/{barang} (update), DELETE barang/{barang} (destroy)
Route::resource('barang', BarangController::class);

// Barang masuk / keluar
Route::post('/barang/{barang}/transaksi', [TransaksiController::class, 'store'])->name('transaksi.store');
Route::delete('/transaksi/{transaksi}', [TransaksiController::class, 'destroy'])->name('transaksi.destroy');
