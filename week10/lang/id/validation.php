<?php

/*
| Task 02 — pesan validasi Bahasa Indonesia (dipakai karena APP_LOCALE=id).
| Hanya aturan yang dipakai di aplikasi ini; aturan lain jatuh ke bahasa Inggris (fallback).
*/

return [
    'required' => ':Attribute wajib diisi.',
    'string' => ':Attribute harus berupa teks.',
    'integer' => ':Attribute harus berupa angka bulat.',
    'date' => ':Attribute bukan tanggal yang valid.',
    'in' => ':Attribute yang dipilih tidak valid.',
    'unique' => ':Attribute sudah dipakai.',
    'max' => [
        'numeric' => ':Attribute maksimal :max.',
        'string' => ':Attribute maksimal :max karakter.',
    ],
    'min' => [
        'numeric' => ':Attribute minimal :min.',
        'string' => ':Attribute minimal :min karakter.',
    ],

    // nama field yang ditampilkan di pesan error
    'attributes' => [
        'kode' => 'kode barang',
        'nama' => 'nama barang',
        'kategori' => 'kategori',
        'satuan' => 'satuan',
        'harga_jual' => 'harga jual',
        'jenis' => 'jenis transaksi',
        'tanggal' => 'tanggal',
        'jumlah' => 'jumlah',
        'harga' => 'harga',
        'keterangan' => 'keterangan',
    ],
];
