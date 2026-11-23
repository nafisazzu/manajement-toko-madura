<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Transaksi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Task 01 — CRUD barang dipindahkan dari closure di routes/web.php (Week 9) ke Controller.
 * Route hanya menunjuk ke method di sini; Controller menerima Request, memvalidasi,
 * memanggil Model (Eloquent), lalu mengembalikan View atau redirect.
 */
class BarangController extends Controller
{
    /** READ — GET /barang */
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $daftarBarang = Barang::denganStok()
            ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w
                ->where('nama', 'like', "%{$q}%")
                ->orWhere('kode', 'like', "%{$q}%")
                ->orWhere('kategori', 'like', "%{$q}%")))
            ->orderBy('kode')
            ->get();

        $semuaBarang = Barang::denganStok()->get();

        return view('barang.index', [
            'daftarBarang' => $daftarBarang,
            'q' => $q,
            'jumlahBarang' => $semuaBarang->count(),
            'totalMasuk' => (int) Transaksi::where('jenis', Transaksi::MASUK)->sum('jumlah'),
            'totalKeluar' => (int) Transaksi::where('jenis', Transaksi::KELUAR)->sum('jumlah'),
            'perluKulakan' => $semuaBarang->filter(fn ($b) => $b->stok() <= Barang::BATAS_MENIPIS)->count(),
            'riwayat' => Transaksi::with('barang')->latest('tanggal')->latest('id')->take(8)->get(),
        ]);
    }

    /** FORM — GET /barang/create */
    public function create(): View
    {
        return view('barang.create', ['barang' => new Barang]);
    }

    /** CREATE — POST /barang */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate(self::aturan());   // Task 02: validasi sebelum simpan
        $barang = Barang::create($data);

        return redirect()->route('barang.show', $barang)
            ->with('sukses', "Barang \"{$barang->nama}\" berhasil ditambahkan.");
    }

    /** READ detail — GET /barang/{barang} */
    public function show(Barang $barang): View
    {
        return view('barang.show', [
            'barang' => $barang,
            'transaksis' => $barang->transaksis()->latest('tanggal')->latest('id')->get(),
        ]);
    }

    /** FORM EDIT — GET /barang/{barang}/edit */
    public function edit(Barang $barang): View
    {
        return view('barang.edit', ['barang' => $barang]);
    }

    /** UPDATE — PUT /barang/{barang} */
    public function update(Request $request, Barang $barang): RedirectResponse
    {
        $data = $request->validate(self::aturan($barang));
        $barang->update($data);

        return redirect()->route('barang.show', $barang)
            ->with('sukses', "Data \"{$barang->nama}\" berhasil diperbarui.");
    }

    /** DELETE — DELETE /barang/{barang} */
    public function destroy(Barang $barang): RedirectResponse
    {
        $nama = $barang->nama;
        $barang->delete();   // transaksi barang ini ikut terhapus (cascade)

        return redirect()->route('barang.index')->with('sukses', "Barang \"{$nama}\" berhasil dihapus.");
    }

    /**
     * Task 02 — aturan validasi barang, dipakai bersama oleh store() & update() (web dan API).
     * Saat update, kode milik barang itu sendiri tidak dianggap duplikat.
     */
    public static function aturan(?Barang $barang = null): array
    {
        return [
            'kode' => ['required', 'string', 'max:20', Rule::unique('barangs', 'kode')->ignore($barang?->id)],
            'nama' => ['required', 'string', 'max:100'],
            'kategori' => ['required', 'string', 'max:50'],
            'satuan' => ['required', 'string', 'max:20'],
            'harga_jual' => ['required', 'integer', 'min:0', 'max:100000000'],
        ];
    }
}
