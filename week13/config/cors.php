<?php

/*
|--------------------------------------------------------------------------
| Task 01 — Configure CORS
|--------------------------------------------------------------------------
| Frontend berjalan di http://localhost:3000, API Laravel di http://localhost:8000.
| Port berbeda = origin berbeda (cross-origin), jadi browser butuh header
| Access-Control-Allow-Origin dari Laravel agar JavaScript boleh membaca respons.
|
| Origin yang diizinkan bisa diubah lewat .env (pisahkan dengan koma):
|   CORS_ALLOWED_ORIGINS=http://localhost:3000,http://127.0.0.1:3000
*/

return [

    // Hanya endpoint API yang perlu CORS.
    'paths' => ['api/*'],

    'allowed_methods' => ['GET', 'POST', 'PUT', 'PATCH', 'DELETE', 'OPTIONS'],

    // Jangan pakai '*': hanya origin frontend yang dikenal yang diizinkan.
    'allowed_origins' => array_values(array_filter(array_map(
        'trim',
        explode(',', env('CORS_ALLOWED_ORIGINS', 'http://localhost:3000,http://127.0.0.1:3000')),
    ))),

    'allowed_origins_patterns' => [],

    // Authorization dibutuhkan untuk Bearer JWT; Content-Type untuk JSON.
    // (Content-Type multipart/FormData diatur otomatis oleh browser.)
    'allowed_headers' => ['Content-Type', 'Authorization', 'Accept', 'X-Requested-With'],

    'exposed_headers' => [],

    // Preflight (OPTIONS) di-cache browser 10 menit.
    'max_age' => 600,

    // Token dikirim lewat header Authorization, bukan cookie, jadi tidak perlu credentials.
    'supports_credentials' => false,

];
