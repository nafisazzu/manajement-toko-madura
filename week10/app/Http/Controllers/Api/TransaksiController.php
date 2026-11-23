<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\TransaksiController as WebTransaksiController;
use App\Models\Barang;
use App\Models\Transaksi;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API barang masuk / keluar (tambahan tema Toko Madura).
 *
 *   GET    /api/transaksis                    semua transaksi (opsional ?jenis=masuk|keluar)
 *   POST   /api/barangs/{barang}/transaksis   catat masuk/keluar  201 (422 jika tidak valid / stok kurang)
 *   DELETE /api/transaksis/{transaksi}        hapus transaksi     200
 */
class TransaksiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $jenis = $request->query('jenis');

        $transaksis = Transaksi::with('barang:id,kode,nama,satuan')
            ->when(in_array($jenis, [Transaksi::MASUK, Transaksi::KELUAR], true), fn ($q) => $q->where('jenis', $jenis))
            ->latest('tanggal')->latest('id')
            ->get();

        return response()->json(['message' => 'Daftar transaksi', 'data' => $transaksis]);
    }

    public function store(Request $request, Barang $barang): JsonResponse
    {
        $data = $request->validate(WebTransaksiController::aturan());

        if ($pesan = WebTransaksiController::cekStok($data, $barang)) {
            return response()->json([
                'message' => $pesan,
                'errors' => ['jumlah' => [$pesan]],
            ], 422);
        }

        $transaksi = $barang->transaksis()->create($data);

        return response()->json([
            'message' => "Barang {$data['jenis']} berhasil dicatat",
            'data' => $transaksi,
            'stok_sekarang' => $barang->stok(),
        ], 201);
    }

    public function destroy(Transaksi $transaksi): JsonResponse
    {
        $barang = $transaksi->barang;

        if ($transaksi->isMasuk() && $barang->stok() - $transaksi->jumlah < 0) {
            return response()->json(['message' => 'Transaksi masuk ini tidak bisa dihapus karena stok akan menjadi minus.'], 422);
        }

        $transaksi->delete();

        return response()->json(['message' => 'Transaksi berhasil dihapus', 'stok_sekarang' => $barang->stok()]);
    }
}
