<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Task 01 — Create Database Structure.
 * Pengganti tabel "programs" di slide: tabel "barangs" untuk master barang Toko Madura.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barangs', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 20)->unique();      // contoh: BRG-001
            $table->string('nama');
            $table->string('kategori', 50);
            $table->string('satuan', 20);              // karung, botol, tabung, ...
            $table->unsignedInteger('harga_jual');
            $table->timestamps();                      // created_at & updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barangs');
    }
};
