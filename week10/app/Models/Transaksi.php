<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model Eloquent untuk tabel "transaksis" (barang masuk / barang keluar).
 */
class Transaksi extends Model
{
    public const MASUK = 'masuk';
    public const KELUAR = 'keluar';

    protected $fillable = [
        'barang_id',
        'jenis',
        'tanggal',
        'jumlah',
        'harga',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date:Y-m-d',
            'jumlah' => 'integer',
            'harga' => 'integer',
        ];
    }

    // Kebalikan relasi: setiap transaksi milik satu barang
    public function barang(): BelongsTo
    {
        return $this->belongsTo(Barang::class);
    }

    public function isMasuk(): bool
    {
        return $this->jenis === self::MASUK;
    }

    public function tanggalFormat(): string
    {
        $bulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        return $this->tanggal->day.' '.$bulan[$this->tanggal->month - 1].' '.$this->tanggal->year;
    }
}
