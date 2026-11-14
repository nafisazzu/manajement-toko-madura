# Sprint 07 — Build Toko Madura Data Management (Pertemuan 9)

**Laravel + CRUD + Database.** Contoh *PresidentKu / tabel `programs`* di slide diganti tema **Toko Madura**:
tabel `barangs` (master barang) dan `transaksis` (barang masuk & barang keluar). Stok = total masuk − total keluar.

Week 7 masih memakai MVC buatan sendiri + file `data/toko.json`. Di Week 9 project dipindah ke **Laravel 13**,
data disimpan di **database** dan dikelola lewat **Migration → Model → Eloquent → CRUD**.

## Cara menjalankan
Butuh **PHP 8.3+** dan **Composer**.

```bash
cd week9
composer run setup        # composer install, .env, APP_KEY, buat database.sqlite, migrate:fresh --seed
php artisan serve
```
Buka http://localhost:8000.

Langkah manual (kalau tidak memakai `composer run setup`):
```bash
composer install
cp .env.example .env                 # Windows: copy .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed     # buat tabel + isi data contoh (9 barang, 18 transaksi)
php artisan serve
```

**Pakai MySQL (XAMPP/Laragon)?** Buat database `toko_madura`, lalu ubah `.env`:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=toko_madura
DB_USERNAME=root
DB_PASSWORD=
```
lalu `php artisan migrate:fresh --seed`.

> PHP masih 8.2? Laravel 13 butuh PHP 8.3. Alternatif: `composer create-project laravel/laravel:^12.0 week9-l12`, lalu salin folder `app/Models`, `database/migrations/2026_*`, `database/seeders`, `routes/web.php`, `resources/views`, `public/css` dari folder ini.

## Struktur yang dikerjakan
```
week9/
├── app/Models/
│   ├── Barang.php          ← Eloquent Model: $fillable, hasMany(Transaksi), stok(), statusStok()
│   └── Transaksi.php       ← Eloquent Model: $fillable, belongsTo(Barang), casts tanggal
├── database/
│   ├── migrations/
│   │   ├── 2026_11_12_000001_create_barangs_table.php
│   │   └── 2026_11_12_000002_create_transaksis_table.php
│   └── seeders/
│       ├── DatabaseSeeder.php      ← isi data contoh lewat Barang::create() / Transaksi::create()
│       └── data/toko.seed.json     ← data contoh yang sama dengan Week 2–7
├── routes/web.php          ← route CRUD (logika ditulis di closure, controller menyusul Pertemuan 10)
├── resources/views/
│   ├── layouts/app.blade.php
│   └── barang/ index, create, edit, show, _form (.blade.php)
├── src/input.css           ← sumber Tailwind
└── public/css/output.css   ← hasil build Tailwind (sudah disertakan)
```

## Struktur tabel
**barangs**: `id`, `kode` (unik), `nama`, `kategori`, `satuan`, `harga_jual`, `created_at`, `updated_at`

**transaksis**: `id`, `barang_id` (FK → barangs.id, ikut terhapus jika barang dihapus), `jenis` (`masuk`/`keluar`), `tanggal`, `jumlah`, `harga`, `keterangan`, `created_at`, `updated_at`

Relasi sederhana: **satu barang punya banyak transaksi** (`Barang::hasMany`, `Transaksi::belongsTo`).

## Route
| Method | URL | Fungsi |
|---|---|---|
| GET | `/barang` | READ — daftar barang + stok, ringkasan, cari, riwayat terbaru |
| GET | `/barang/create` | form tambah barang |
| POST | `/barang` | CREATE — `Barang::create($data)` |
| GET | `/barang/{id}` | READ — detail barang + riwayat transaksinya + form catat transaksi |
| GET | `/barang/{id}/edit` | form edit |
| PUT | `/barang/{id}` | UPDATE — `$barang->update($data)` |
| DELETE | `/barang/{id}` | DELETE — `$barang->delete()` |
| POST | `/barang/{id}/transaksi` | catat barang masuk / keluar (keluar > stok ditolak) |
| DELETE | `/transaksi/{id}` | hapus transaksi (ditolak jika stok jadi minus) |
| GET | `/uji-eloquent` | Task 02: hasil `Barang::all()` dan `Barang::find(1)` dalam JSON |

## Pemetaan task
| Task | Yang dikerjakan |
|---|---|
| Task 01 — Create Database Structure | Migration `create_barangs_table` & `create_transaksis_table`, dijalankan dengan `php artisan migrate` |
| Task 02 — Build Model | `App\Models\Barang` & `Transaksi` (extends Model, `$fillable`, relasi). Uji `all()`, `find(1)` di `/uji-eloquent`; `create()` dipakai di seeder & form tambah |
| Task 03 — Build CRUD | Halaman Data Barang: Create, Read, Update, Delete + catat barang masuk/keluar. Semua data dari database, tidak ada data hard-code di HTML |

## Checklist Sprint 07
- [x] Laravel project berjalan &nbsp; - [x] Database terkoneksi (SQLite, bisa MySQL)
- [x] Migration dibuat &nbsp; - [x] Tabel `barangs` & `transaksis` tersedia &nbsp; - [x] Struktur tabel benar (id, kolom data, timestamps)
- [x] Model `Barang` dibuat &nbsp; - [x] `$fillable` dibuat &nbsp; - [x] Eloquent digunakan
- [x] CREATE &nbsp; - [x] READ &nbsp; - [x] UPDATE &nbsp; - [x] DELETE
- [x] Data berasal dari database &nbsp; - [x] Data tampil di halaman Toko Madura &nbsp; - [x] Tidak hard-code &nbsp; - [x] Week 2–7 tidak diubah
- [x] Diuji: tambah BRG-010 → muncul di tabel; kode duplikat ditolak; masuk 20 → stok 20; keluar 50 ditolak; keluar 3 → stok 17; edit nama & harga tersimpan; hapus transaksi masuk yang membuat stok minus ditolak; hapus barang → transaksinya ikut terhapus; cari "sembako" → 4 barang; tampilan mobile tanpa overflow
- [ ] Commit & push

## Demo — Show Your Toko Madura
1. **Database**: buka tabel `barangs` (DB Browser for SQLite / phpMyAdmin) → 9 baris + `created_at`, `updated_at`.
2. **Create**: Tambah Barang → isi `BRG-010 Rokok Kretek 12` → tabel bertambah jadi 10 baris.
3. **Read**: halaman `/barang` menampilkan data dari tabel, bukan dari HTML.
4. **Update**: Edit → ubah harga → kolom `harga_jual` & `updated_at` berubah.
5. **Delete**: Hapus → baris hilang dari tabel (transaksinya ikut terhapus).
6. **Code**: tunjukkan migration, model (`$fillable`), dan Eloquent (`all()`, `find()`, `create()`).

## Jawaban refleksi (Slide 15)
1. **Apa fungsi Migration?** Mendefinisikan struktur tabel lewat kode PHP, sehingga tabel bisa dibuat (`migrate`), dihapus (`rollback`), dan disamakan di komputer lain tanpa membuat tabel manual.
2. **Apa fungsi Model?** Mewakili satu tabel dalam bentuk class (`Barang` ↔ `barangs`), menentukan kolom yang boleh diisi (`$fillable`), relasi antar data, dan aturan seperti perhitungan stok.
3. **Apa fungsi Eloquent?** ORM Laravel untuk mengelola data database sebagai object: `Barang::all()`, `find()`, `create()`, `update()`, `delete()` tanpa menulis SQL manual.
4. **Perbedaan `Barang::all()` dan `Barang::find(1)`?** `all()` mengambil semua baris dan mengembalikan banyak object (Collection); `find(1)` mengambil satu baris berdasarkan `id` = 1 dan mengembalikan satu object (atau `null` jika tidak ada).
5. **Apa yang dimaksud CRUD?** Create (tambah), Read (tampilkan), Update (ubah), Delete (hapus) — empat operasi dasar untuk mengelola data.

**Apa yang berubah setelah Toko Madura memakai database?** Data tidak lagi hard-code atau disimpan di file JSON. Data tersimpan di tabel, dibaca Laravel lewat Eloquent, lalu ditampilkan oleh Blade View. Data tetap ada setelah server dimatikan, stok dihitung langsung oleh database (`SUM`), dan menambah fitur cukup menambah route/view tanpa mengubah cara penyimpanan.
