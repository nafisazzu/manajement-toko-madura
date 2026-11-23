<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\BarangController as WebBarangController;
use App\Http\Controllers\Controller;
use App\Models\Barang;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

/**
 * Task 03 — RESTful API barang. Proses sama dengan versi web (Request → Validation → Eloquent),
 * bedanya hasil dikirim sebagai JSON + HTTP status code, bukan halaman HTML.
 *
 *   GET    /api/barangs        index()    200
 *   POST   /api/barangs        store()    201 (422 jika tidak valid)
 *   GET    /api/barangs/{id}   show()     200 (404 jika tidak ada)
 *   PUT    /api/barangs/{id}   update()   200 (422 / 404)
 *   DELETE /api/barangs/{id}   destroy()  200 (404)
 */
class BarangController extends Controller
{
    public function index(): JsonResponse
    {
        $barangs = Barang::denganStok()->orderBy('kode')->get();

        return response()->json([
            'message' => 'Daftar barang',
            'data' => $barangs->map(fn (Barang $b) => $this->format($b)),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate(WebBarangController::aturan());
        $barang = Barang::create($data);

        return response()->json([
            'message' => 'Barang berhasil ditambahkan',
            'data' => $this->format($barang),
        ], 201);
    }

    public function show(Barang $barang): JsonResponse
    {
        return response()->json([
            'message' => 'Detail barang',
            'data' => $this->format($barang) + [
                'transaksis' => $barang->transaksis()->latest('tanggal')->get()
                    ->map(fn ($t) => Arr::only($t->toArray(), ['id', 'jenis', 'tanggal', 'jumlah', 'harga', 'keterangan'])),
            ],
        ]);
    }

    public function update(Request $request, Barang $barang): JsonResponse
    {
        $data = $request->validate(WebBarangController::aturan($barang));
        $barang->update($data);

        return response()->json([
            'message' => 'Barang berhasil diperbarui',
            'data' => $this->format($barang),
        ]);
    }

    public function destroy(Barang $barang): JsonResponse
    {
        $barang->delete();

        return response()->json(['message' => "Barang {$barang->nama} berhasil dihapus"]);
    }

    /** Bentuk data barang yang dikirim ke client (termasuk stok). */
    private function format(Barang $barang): array
    {
        return [
            'id' => $barang->id,
            'kode' => $barang->kode,
            'nama' => $barang->nama,
            'kategori' => $barang->kategori,
            'satuan' => $barang->satuan,
            'harga_jual' => $barang->harga_jual,
            'stok' => $barang->stok(),
            'status_stok' => $barang->statusStok()['label'],
            'created_at' => $barang->created_at?->toDateTimeString(),
            'updated_at' => $barang->updated_at?->toDateTimeString(),
        ];
    }
}
