<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Week 14 — URL SEO-friendly: tambah kolom slug (contoh: /program/program-sembako-murah).
     */
    public function up(): void
    {
        Schema::table('programs', function (Blueprint $table): void {
            $table->string('slug')->nullable()->unique()->after('name');
        });

        // Isi slug untuk data yang sudah ada.
        $used = [];
        foreach (DB::table('programs')->orderBy('id')->get(['id', 'name']) as $row) {
            $base = Str::slug($row->name) ?: 'program';
            $slug = $base;
            $i = 2;
            while (in_array($slug, $used, true)) {
                $slug = $base . '-' . $i++;
            }
            $used[] = $slug;
            DB::table('programs')->where('id', $row->id)->update(['slug' => $slug]);
        }
    }

    public function down(): void
    {
        Schema::table('programs', function (Blueprint $table): void {
            $table->dropUnique(['slug']);
            $table->dropColumn('slug');
        });
    }
};
