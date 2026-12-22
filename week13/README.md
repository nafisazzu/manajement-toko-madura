# Week 13 — CORS & API Integration (Toko Madura)

Melanjutkan Week 12 (Laravel 12 + JWT + upload gambar). Sekarang ada **frontend terpisah** (`frontend/`, port **3000**) yang memanggil **Laravel REST API** (port **8000**). Port berbeda = origin berbeda, sehingga CORS wajib dikonfigurasi.

Contoh *PresidentKu* di slide diganti tema **Toko Madura** (resource `programs`, sama seperti Week 12).

## Pemetaan Task (Sprint 11)

| Task | Implementasi |
|---|---|
| **Task 01 — Configure CORS** | `config/cors.php`: `paths: api/*`, `allowed_origins` dari `.env` (`CORS_ALLOWED_ORIGINS`, default `http://localhost:3000`), header `Authorization` & `Content-Type` diizinkan. Middleware `HandleCors` sudah aktif otomatis di Laravel 12. |
| **Task 02 — Consume Program API** | `frontend/js/api.js` → `Api.list()` (`GET /api/programs`), `frontend/js/app.js` → `loadPrograms()` merender kartu program dari JSON (bukan data hard-code), lengkap dengan state loading & error. |
| **Task 03 — Connect CRUD** | Form tambah/edit + tombol hapus di UI → `POST /api/programs`, `PUT /api/programs/{id}`, `DELETE /api/programs/{id}`. Respons sukses/error (termasuk validasi 422) ditampilkan. |
| **JWT** | Login `POST /api/login`, token disimpan di `sessionStorage`, dikirim sebagai `Authorization: Bearer <token>` pada semua request protected; 401 → kembali ke halaman login. |
| **Upload file** | Create/Update memakai `FormData` (Content-Type multipart diatur browser otomatis). |

> **Catatan UPDATE dengan gambar:** PHP tidak mem-parse `multipart/form-data` pada method `PUT`. Frontend mengirim `POST /api/programs/{id}` dengan field `_method=PUT` (method spoofing Laravel), yang diarahkan ke route `PUT /api/programs/{id}`.

## Cara Menjalankan

Terminal 1 — API Laravel (port 8000):
```bash
cd week13
composer install
cp .env.example .env
php artisan key:generate
php artisan jwt:secret
# Windows PowerShell: New-Item -ItemType File -Force database/database.sqlite
touch database/database.sqlite
php artisan migrate --seed
php artisan storage:link
php artisan serve --host=localhost --port=8000
```

Terminal 2 — Frontend (port 3000):
```bash
cd week13
php -S localhost:3000 -t frontend
# atau: npx serve frontend -l 3000
```

Buka **http://localhost:3000** → login `admin@tokomadura.com` / `password123`.

> Gunakan `localhost` (bukan `127.0.0.1`) di kedua server agar sesuai `APP_URL` dan `API_BASE`. Jika memakai host/port lain, ubah `frontend/js/config.js` dan `CORS_ALLOWED_ORIGINS` di `.env` (lalu `php artisan config:clear`).

## Demo & Bukti Pengujian

Panel **Log Request** di frontend menampilkan method, endpoint, dan status tiap request. Urutan demo:

1. **GET** — daftar program tampil setelah login (200).
2. **CREATE** — tambah program + gambar (201).
3. **UPDATE** — edit nama/gambar (200).
4. **DELETE** — hapus program (200).
5. **JWT** — tanpa token → 401; setelah login → 200; setelah logout token tidak berlaku lagi.
6. **CORS** — buka DevTools → Network: respons berisi `Access-Control-Allow-Origin: http://localhost:3000`, tidak ada CORS error di Console. Uji kebalikannya: kosongkan `CORS_ALLOWED_ORIGINS`, `php artisan config:clear`, refresh → muncul error CORS dan UI menampilkan pesan gagal terhubung.

Uji via terminal (preflight):
```bash
curl -i -X OPTIONS http://localhost:8000/api/programs \
  -H "Origin: http://localhost:3000" \
  -H "Access-Control-Request-Method: POST" \
  -H "Access-Control-Request-Headers: authorization,content-type"
```

## Jawaban Review Singkat

1. **CORS** — mekanisme berbasis *response header* yang memberi tahu browser origin mana yang boleh membaca respons.
2. **Origin** — kombinasi protocol + host + port.
3. **Same vs cross-origin** — same-origin jika ketiganya sama; `localhost:3000` vs `localhost:8000` cross-origin (port beda).
4. **Kenapa browser memeriksa CORS** — menerapkan same-origin policy agar situs lain tidak bebas membaca respons dari API.
5. **`fetch()`** — mengirim HTTP request dari JavaScript, mengembalikan Promise.
6. **Menerima JSON** — `response.json()` lalu data dipakai untuk render UI.
7. **POST** — tentukan `method: 'POST'`, header, dan `body` (JSON atau `FormData`).
8. **JWT** — token dari login dikirim lewat `Authorization: Bearer`.
9. **CORS & API integration** — CORS menentukan apakah browser mengizinkan frontend membaca respons API lintas origin; CORS bukan autentikasi.
10. **Komunikasi frontend–backend** — frontend kirim HTTP request ke endpoint, backend memproses dan membalas JSON.

## Checklist
- [x] CORS dikonfigurasi, origin frontend dikenali
- [x] GET / POST / UPDATE / DELETE berhasil, JSON diproses, data tampil
- [x] Login API berhasil, Bearer token dipakai, protected API dapat diakses
- [ ] Commit & push: `git add . && git commit -m "week13: CORS and API integration" && git push`

## Struktur Tambahan Week 13
```
config/cors.php          # Task 01
frontend/index.html      # UI
frontend/js/config.js    # API_BASE
frontend/js/api.js       # fetch + JWT + FormData
frontend/js/app.js       # render, CRUD, login/logout
frontend/css/style.css
```
