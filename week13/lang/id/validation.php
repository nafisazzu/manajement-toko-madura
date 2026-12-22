<?php

return [
    'required' => ':Attribute wajib diisi.',
    'string'   => ':Attribute harus berupa teks.',
    'image'    => ':Attribute harus berupa file gambar (JPG, JPEG, PNG, GIF, BMP, SVG, atau WEBP).',
    'uploaded' => ':Attribute gagal diunggah.',
    'mimes'    => ':Attribute harus berformat: :values.',
    'max'      => [
        'numeric' => ':Attribute maksimal :max.',
        'file'    => 'Ukuran :attribute maksimal :max KB (2 MB).',
        'string'  => ':Attribute maksimal :max karakter.',
    ],
    'min'      => [
        'numeric' => ':Attribute minimal :min.',
        'string'  => ':Attribute minimal :min karakter.',
    ],

    'attributes' => [
        'name'        => 'nama program',
        'description' => 'deskripsi program',
        'image'       => 'gambar program',
    ],
];
