<?php

use App\Models\Barang;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;

/*
|--------------------------------------------------------------------------
| Sprint 07 — Toko Madura Data Management (Laravel + CRUD + Database)
|--------------------------------------------------------------------------
| Sesuai materi Pertemuan 9, logika CRUD sengaja ditulis langsung di route
| (closure) memakai Model Eloquent. Pada Pertemuan 10 (Controller, Routing,
| Validation) isi closure ini akan dipindah ke BarangController.
*/

Route::redirect('/', '/barang');

// Pesan validasi berbahasa Indonesia
$pesan = [
    'required' => ':attribute wajib diisi.',
    'unique' => ':attribute sudah dipakai barang lain.',
    'integer' => ':attribute harus berupa angka bulat.',
    'min' => ':attribute minimal :min.',
    'max' => ':attribute maksimal :max.',
    'date' => ':attribute bukan tanggal yang valid.',
    'in' => ':attribute tidak valid.',
];

// Aturan input barang (dipakai saat CREATE dan UPDATE)
$aturanBarang = fn (?Barang $barang = null) => [
    'kode' => ['required', 'string', 'max:20', Rule::unique('barangs', 'kode')->ignore($barang?->id)],
    'nama' => ['required', 'string', 'max:100'],
    'kategori' => ['required', 'string', 'max:50'],
    'satuan' => ['required', 'string', 'max:20'],
    'harga_jual' => ['required', 'integer', 'min:0', 'max:100000000'],
];

/* ===== READ: daftar barang + stok ===== */
Route::get('/barang', function (Request $request) {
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
})->name('barang.index');

/* ===== CREATE: form tambah barang ===== */
Route::get('/barang/create', function () {
    return view('barang.create', ['barang' => new Barang]);
})->name('barang.create');

/* ===== CREATE: simpan barang baru ke database ===== */
Route::post('/barang', function (Request $request) use ($aturanBarang, $pesan) {
    $data = $request->validate($aturanBarang(), $pesan);
    $barang = Barang::create($data);

    return redirect()->route('barang.show', $barang)
        ->with('sukses', "Barang \"{$barang->nama}\" berhasil ditambahkan.");
})->name('barang.store');

/* ===== READ: detail satu barang + riwayat transaksinya ===== */
Route::get('/barang/{barang}', function (Barang $barang) {
    return view('barang.show', [
        'barang' => $barang,
        'transaksis' => $barang->transaksis()->latest('tanggal')->latest('id')->get(),
    ]);
})->whereNumber('barang')->name('barang.show');

/* ===== UPDATE: form edit barang ===== */
Route::get('/barang/{barang}/edit', function (Barang $barang) {
    return view('barang.edit', ['barang' => $barang]);
})->name('barang.edit');

/* ===== UPDATE: simpan perubahan ===== */
Route::put('/barang/{barang}', function (Request $request, Barang $barang) use ($aturanBarang, $pesan) {
    $data = $request->validate($aturanBarang($barang), $pesan);
    $barang->update($data);

    return redirect()->route('barang.show', $barang)
        ->with('sukses', "Data \"{$barang->nama}\" berhasil diperbarui.");
})->name('barang.update');

/* ===== DELETE: hapus barang (transaksinya ikut terhapus) ===== */
Route::delete('/barang/{barang}', function (Barang $barang) {
    $nama = $barang->nama;
    $barang->delete();

    return redirect()->route('barang.index')->with('sukses', "Barang \"{$nama}\" berhasil dihapus.");
})->name('barang.destroy');

/* ===== CREATE transaksi: catat barang masuk / keluar ===== */
Route::post('/barang/{barang}/transaksi', function (Request $request, Barang $barang) use ($pesan) {
    $data = $request->validate([
        'jenis' => ['required', Rule::in([Transaksi::MASUK, Transaksi::KELUAR])],
        'tanggal' => ['required', 'date'],
        'jumlah' => ['required', 'integer', 'min:1', 'max:100000'],
        'harga' => ['required', 'integer', 'min:0', 'max:100000000'],
        'keterangan' => ['nullable', 'string', 'max:100'],
    ], $pesan);

    // aturan stok: barang keluar tidak boleh melebihi stok yang ada
    if ($data['jenis'] === Transaksi::KELUAR && $data['jumlah'] > $barang->stok()) {
        return back()->withInput()
            ->withErrors(['jumlah' => "Stok {$barang->nama} hanya {$barang->stok()} {$barang->satuan}."]);
    }

    $barang->transaksis()->create($data);
    $label = $data['jenis'] === Transaksi::MASUK ? 'masuk' : 'keluar';

    return redirect()->route('barang.show', $barang)
        ->with('sukses', "Barang {$label} {$data['jumlah']} {$barang->satuan} tercatat. Stok sekarang {$barang->stok()}.");
})->name('transaksi.store');

/* ===== DELETE transaksi ===== */
Route::delete('/transaksi/{transaksi}', function (Transaksi $transaksi) {
    $barang = $transaksi->barang;

    // menghapus barang masuk tidak boleh membuat stok jadi minus
    if ($transaksi->isMasuk() && $barang->stok() - $transaksi->jumlah < 0) {
        return back()->withErrors(['transaksi' => 'Transaksi masuk ini tidak bisa dihapus karena stok akan menjadi minus.']);
    }

    $transaksi->delete();

    return redirect()->route('barang.show', $barang)->with('sukses', 'Transaksi berhasil dihapus.');
})->name('transaksi.destroy');

/* ===== Task 02 — Uji Eloquent: all(), find(1) ===== */
Route::get('/uji-eloquent', function () {
    $barangs = Barang::all();   // banyak object (Collection)
    $barang = Barang::find(1);  // satu object (atau null)

    return response()->json([
        'Barang::all() -> jumlah' => $barangs->count(),
        'Barang::all() -> nama' => $barangs->pluck('nama'),
        'Barang::find(1)' => $barang,
        'Barang::find(1)->transaksis()->count()' => $barang?->transaksis()->count(),
    ], 200, [], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
})->name('uji-eloquent');
