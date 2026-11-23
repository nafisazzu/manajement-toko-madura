<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Task 02 — Model Eloquent untuk tabel "barangs".
 * Week 7: class Barang biasa + data dari JSON. Week 9: extends Model, data dari database.
 */
class Barang extends Model
{
    public const BATAS_MENIPIS = 5;

    // kolom yang boleh diisi lewat Barang::create([...]) / $barang->update([...])
    protected $fillable = [
        'kode',
        'nama',
        'kategori',
        'satuan',
        'harga_jual',
    ];

    // Relasi sederhana: satu barang punya banyak transaksi
    public function transaksis(): HasMany
    {
        return $this->hasMany(Transaksi::class);
    }

    /**
     * Scope: tambahkan kolom total_masuk & total_keluar (dihitung oleh database).
     * Pemakaian: Barang::denganStok()->get()
     */
    public function scopeDenganStok(Builder $query): Builder
    {
        return $query
            ->withSum(['transaksis as total_masuk' => fn ($q) => $q->where('jenis', Transaksi::MASUK)], 'jumlah')
            ->withSum(['transaksis as total_keluar' => fn ($q) => $q->where('jenis', Transaksi::KELUAR)], 'jumlah');
    }

    // Stok = total masuk - total keluar
    public function stok(): int
    {
        if (array_key_exists('total_masuk', $this->attributes)) {
            return (int) $this->total_masuk - (int) $this->total_keluar;
        }

        $masuk = $this->transaksis()->where('jenis', Transaksi::MASUK)->sum('jumlah');
        $keluar = $this->transaksis()->where('jenis', Transaksi::KELUAR)->sum('jumlah');

        return (int) $masuk - (int) $keluar;
    }

    /** @return array{label: string, kelas: string} */
    public function statusStok(): array
    {
        $stok = $this->stok();

        return match (true) {
            $stok <= 0 => ['label' => 'Habis', 'kelas' => 'badge-habis'],
            $stok <= self::BATAS_MENIPIS => ['label' => 'Menipis', 'kelas' => 'badge-menipis'],
            default => ['label' => 'Aman', 'kelas' => 'badge-aman'],
        };
    }

    public function hargaFormat(): string
    {
        return 'Rp'.number_format($this->harga_jual, 0, ',', '.');
    }
}
