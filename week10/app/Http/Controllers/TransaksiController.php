<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Transaksi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Mencatat barang masuk / barang keluar untuk satu barang (halaman web).
 */
class TransaksiController extends Controller
{
    /** CREATE — POST /barang/{barang}/transaksi */
    public function store(Request $request, Barang $barang): RedirectResponse
    {
        $data = $request->validate(self::aturan());

        // aturan bisnis: barang keluar tidak boleh melebihi stok
        if ($pesan = self::cekStok($data, $barang)) {
            return back()->withInput()->withErrors(['jumlah' => $pesan]);
        }

        $barang->transaksis()->create($data);

        return redirect()->route('barang.show', $barang)
            ->with('sukses', "Barang {$data['jenis']} {$data['jumlah']} {$barang->satuan} tercatat. Stok sekarang {$barang->stok()}.");
    }

    /** DELETE — DELETE /transaksi/{transaksi} */
    public function destroy(Transaksi $transaksi): RedirectResponse
    {
        $barang = $transaksi->barang;

        if ($transaksi->isMasuk() && $barang->stok() - $transaksi->jumlah < 0) {
            return back()->withErrors(['transaksi' => 'Transaksi masuk ini tidak bisa dihapus karena stok akan menjadi minus.']);
        }

        $transaksi->delete();

        return redirect()->route('barang.show', $barang)->with('sukses', 'Transaksi berhasil dihapus.');
    }

    public static function aturan(): array
    {
        return [
            'jenis' => ['required', Rule::in([Transaksi::MASUK, Transaksi::KELUAR])],
            'tanggal' => ['required', 'date'],
            'jumlah' => ['required', 'integer', 'min:1', 'max:100000'],
            'harga' => ['required', 'integer', 'min:0', 'max:100000000'],
            'keterangan' => ['nullable', 'string', 'max:100'],
        ];
    }

    /** Kembalikan pesan error jika barang keluar melebihi stok, null jika aman. */
    public static function cekStok(array $data, Barang $barang): ?string
    {
        if ($data['jenis'] === Transaksi::KELUAR && $data['jumlah'] > $barang->stok()) {
            return "Stok {$barang->nama} hanya {$barang->stok()} {$barang->satuan}.";
        }

        return null;
    }
}
