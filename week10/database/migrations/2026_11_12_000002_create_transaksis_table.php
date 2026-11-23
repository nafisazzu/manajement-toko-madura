<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel "transaksis": catatan barang masuk & barang keluar.
 * Relasi: satu barang punya banyak transaksi (barang_id -> barangs.id).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('barang_id')->constrained('barangs')->cascadeOnDelete();
            $table->string('jenis', 6);                // "masuk" atau "keluar"
            $table->date('tanggal');
            $table->unsignedInteger('jumlah');
            $table->unsignedInteger('harga');          // harga beli (masuk) / harga jual (keluar) per satuan
            $table->string('keterangan', 100)->nullable(); // supplier atau alasan keluar
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};
