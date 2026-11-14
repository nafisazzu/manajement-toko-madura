<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\Transaksi;
use Illuminate\Database\Seeder;

/**
 * Data awal = data contoh yang sama dengan Week 2–7 (9 barang, 9 masuk, 9 keluar).
 * Dulu disimpan di data/toko.json, sekarang dimasukkan ke database lewat Eloquent.
 *
 * Jalankan: php artisan migrate:fresh --seed
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $data = json_decode(file_get_contents(__DIR__.'/data/toko.seed.json'), true);

        $idPerKode = [];
        foreach ($data['barang'] as $b) {
            $barang = Barang::create([
                'kode' => $b['kode'],
                'nama' => $b['nama'],
                'kategori' => $b['kategori'],
                'satuan' => $b['satuan'],
                'harga_jual' => $b['hargaJual'],
            ]);
            $idPerKode[$b['kode']] = $barang->id;
        }

        foreach ($data['transaksi'] as $t) {
            Transaksi::create([
                'barang_id' => $idPerKode[$t['kode']],
                'jenis' => $t['jenis'],
                'tanggal' => $t['tanggal'],
                'jumlah' => $t['jumlah'],
                'harga' => $t['harga'],
                'keterangan' => $t['keterangan'],
            ]);
        }
    }
}
