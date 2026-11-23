# Sprint 08 — Controller, Routing & Validation (Pertemuan 10)

Lanjutan Week 9 (Laravel + database Toko Madura). Contoh *PresidentKu / `ProgramController`* di slide diganti tema **Toko Madura**:
`BarangController` untuk data barang, `TransaksiController` untuk barang masuk & keluar, plus **REST API** berformat JSON.

| | Week 9 | Week 10 |
|---|---|---|
| Logika CRUD | ditulis di closure `routes/web.php` | dipindah ke **Controller** |
| Routing | `Route::get(..., function () {...})` | `Route::resource('barang', BarangController::class)` |
| Validation | aturan di file route | `$request->validate(...)` di Controller + pesan Bahasa Indonesia |
| Output | HTML saja | HTML (web) **dan** JSON (`/api/...`) dengan HTTP status code |

## Cara menjalankan
Butuh **PHP 8.3+** dan **Composer**.
```bash
cd week10
composer run setup        # composer install, .env, APP_KEY, database.sqlite, migrate:fresh --seed
php artisan serve
```
- Web: http://localhost:8000
- API: http://localhost:8000/api/barangs

Tidak memakai `composer run setup`? Jalankan: `composer install`, salin `.env.example` → `.env`, `php artisan key:generate`, `php artisan migrate:fresh --seed`, `php artisan serve`.

## Struktur yang ditambahkan / diubah
```
week10/
├── app/Http/Controllers/
│   ├── BarangController.php        ← Task 01: index, create, store, show, edit, update, destroy (web)
│   ├── TransaksiController.php     ← catat barang masuk/keluar + hapus transaksi (web)
│   └── Api/
│       ├── BarangController.php    ← Task 03: REST API barang (JSON)
│       └── TransaksiController.php ← REST API barang masuk/keluar (JSON)
├── routes/
│   ├── web.php                     ← route hanya menunjuk ke Controller
│   └── api.php                     ← Route::apiResource('barangs', ...)
├── bootstrap/app.php               ← daftarkan routes/api.php + respons JSON 404
├── lang/id/validation.php          ← Task 02: pesan validasi Bahasa Indonesia (APP_LOCALE=id)
├── postman/toko-madura-api.postman_collection.json  ← koleksi pengujian API
└── resources/views/barang/_form.blade.php           ← tampilkan error per field (form memakai novalidate)
```
Model, migration, dan seeder sama dengan Week 9.

## Task 01 — Move CRUD into Controller
| Method Controller | HTTP | URL | Fungsi |
|---|---|---|---|
| `index()` | GET | `/barang` | READ daftar barang + stok, cari, riwayat |
| `create()` | GET | `/barang/create` | FORM tambah |
| `store()` | POST | `/barang` | CREATE |
| `show()` | GET | `/barang/{id}` | READ detail + riwayat transaksi |
| `edit()` | GET | `/barang/{id}/edit` | FORM edit |
| `update()` | PUT/PATCH | `/barang/{id}` | UPDATE |
| `destroy()` | DELETE | `/barang/{id}` | DELETE |
| `TransaksiController@store` | POST | `/barang/{id}/transaksi` | catat barang masuk / keluar |
| `TransaksiController@destroy` | DELETE | `/transaksi/{id}` | hapus transaksi |

`Route::resource('barang', BarangController::class)` membuat 7 route pertama sekaligus. Form HTML hanya bisa GET/POST, jadi PUT dan DELETE dikirim lewat `@method('PUT')` / `@method('DELETE')`.

## Task 02 — Request & Validation
Aturan dipakai bersama oleh web dan API (`BarangController::aturan()`):
| Field | Aturan |
|---|---|
| kode | `required`, `string`, `max:20`, `unique` (kecuali milik barang itu sendiri saat update) |
| nama | `required`, `string`, `max:100` |
| kategori | `required`, `string`, `max:50` |
| satuan | `required`, `string`, `max:20` |
| harga_jual | `required`, `integer`, `min:0` |

Transaksi: `jenis` harus `masuk`/`keluar`, `tanggal` valid, `jumlah` bilangan bulat ≥ 1, dan **barang keluar tidak boleh melebihi stok**.

Hasil uji di form web:
- Semua kosong → "Kode barang wajib diisi.", "Nama barang wajib diisi.", … (field ditandai merah, data tidak disimpan)
- Nama 101 karakter → "Nama barang maksimal 100 karakter." (isian lain tetap terisi lewat `old()`)
- Kode `BRG-001` dipakai lagi → "Kode barang sudah dipakai."
- Data valid → tersimpan, redirect ke detail barang

## Task 03 — RESTful API
| Method | Endpoint | Fungsi | Status |
|---|---|---|---|
| GET | `/api/barangs` | semua barang (+ stok) | 200 |
| POST | `/api/barangs` | tambah barang | 201 / 422 |
| GET | `/api/barangs/{id}` | detail barang + transaksinya | 200 / 404 |
| PUT/PATCH | `/api/barangs/{id}` | ubah barang | 200 / 422 / 404 |
| DELETE | `/api/barangs/{id}` | hapus barang | 200 / 404 |
| GET | `/api/transaksis?jenis=masuk\|keluar` | daftar transaksi | 200 |
| POST | `/api/barangs/{id}/transaksis` | catat barang masuk / keluar | 201 / 422 |
| DELETE | `/api/transaksis/{id}` | hapus transaksi | 200 / 422 |

Contoh `POST /api/barangs` (header `Accept: application/json`):
```json
{ "kode": "BRG-010", "nama": "Rokok Kretek 12", "kategori": "Rokok", "satuan": "bungkus", "harga_jual": 24000 }
```
Respons `201 Created`:
```json
{ "message": "Barang berhasil ditambahkan",
  "data": { "id": 10, "kode": "BRG-010", "nama": "Rokok Kretek 12", "kategori": "Rokok", "satuan": "bungkus",
            "harga_jual": 24000, "stok": 0, "status_stok": "Habis", "created_at": "...", "updated_at": "..." } }
```
Data kosong → `422`:
```json
{ "message": "Kode barang wajib diisi. (dan 4 kesalahan lainnya)",
  "errors": { "kode": ["Kode barang wajib diisi."], "nama": ["Nama barang wajib diisi."], "...": ["..."] } }
```
ID tidak ada → `404` `{ "message": "Data tidak ditemukan." }`

### Testing API dengan Postman
Import `postman/toko-madura-api.postman_collection.json` (variabel `base_url` = `http://localhost:8000/api`), lalu jalankan berurutan setelah `php artisan migrate:fresh --seed`. Hasil uji (newman):

| # | Request | Hasil |
|---|---|---|
| 01 | GET /barangs | 200 OK |
| 02 | POST /barangs | 201 Created |
| 03 | GET /barangs/1 | 200 OK |
| 04 | PUT /barangs/10 | 200 OK |
| 05 | DELETE /barangs/10 | 200 OK |
| 06 | POST /barangs data kosong | 422 |
| 07 | POST /barangs nama > 100 karakter | 422 |
| 08 | GET /barangs/999 | 404 |
| — | GET /transaksis, GET /transaksis?jenis=keluar | 200 |
| — | POST barang masuk LPG 10 tabung | 201 |
| — | POST barang keluar 99 tabung (stok 10) | 422 |
| — | DELETE /transaksis/18 | 200 |

## Completion Checklist
- [x] Controller dibuat &nbsp; - [x] CRUD dipindahkan ke Controller &nbsp; - [x] Controller menerima Request
- [x] GET &nbsp; - [x] POST &nbsp; - [x] PUT/PATCH &nbsp; - [x] DELETE
- [x] Required &nbsp; - [x] Max length &nbsp; - [x] Validation error tampil &nbsp; - [x] Data valid dapat disimpan
- [x] GET API &nbsp; - [x] POST API &nbsp; - [x] GET detail &nbsp; - [x] UPDATE API &nbsp; - [x] DELETE API &nbsp; - [x] JSON response
- [x] Status code tepat (200, 201, 404, 422) &nbsp; - [x] Endpoint diuji &nbsp; - [x] API testing berhasil
- [ ] Commit & push

## Jawaban Review
1. **Apa fungsi Controller?** Pengatur alur aplikasi: menerima request dari route, memvalidasi input, memanggil Model/Eloquent, lalu mengembalikan response (View, redirect, atau JSON).
2. **Apa fungsi Route?** Menghubungkan URL + HTTP method dengan method Controller yang dijalankan, misalnya `GET /barang` → `BarangController@index`.
3. **Apa yang diterima Controller?** Object `Request` berisi data yang dikirim pengguna (isi form/JSON, query `?q=`, method, header), dan parameter URL seperti `{barang}` yang otomatis diubah jadi Model lewat route model binding.
4. **Mengapa validation dilakukan?** Agar hanya data yang benar dan lengkap yang masuk database (tidak kosong, tidak terlalu panjang, angka valid, kode tidak dobel, stok tidak minus) dan pengguna mendapat pesan kesalahan yang jelas.
5. **Perbedaan HTML response dan JSON response?** HTML response berupa halaman jadi untuk dilihat di browser; JSON response berupa data mentah terstruktur yang dipakai aplikasi client lain (web frontend, mobile) untuk ditampilkan sendiri.
6. **Apa fungsi HTTP method?** Menunjukkan jenis operasi pada data: GET membaca, POST menambah, PUT/PATCH mengubah, DELETE menghapus.
7. **Arti status 200, 201, 404, 422?** 200 = berhasil; 201 = data baru berhasil dibuat; 404 = data/endpoint tidak ditemukan; 422 = data tidak lolos validasi.
8. **Bagaimana alur request sampai database?** User mengirim request → Route mencocokkan URL & method → Controller menerima Request → Validation memeriksa data → Model/Eloquent menjalankan query → Database menyimpan/mengambil data → Controller mengirim response (View atau JSON) ke user.

**Apa yang berubah setelah CRUD Toko Madura memiliki Controller, Routing, dan Validation?** File route jadi pendek dan hanya berisi daftar URL; semua logika ada di Controller sehingga mudah dicari dan dipakai ulang (aturan validasi yang sama dipakai web dan API). Input salah ditolak sebelum menyentuh database dengan pesan yang jelas, dan data barang sekarang juga bisa dipakai aplikasi lain lewat REST API, misalnya aplikasi mobile Toko Madura.
