# Week 12 — File Upload & Storage (Programs Toko Madura)

Project Laravel 12 untuk **Week 12** dengan implementasi upload gambar pada tabel `programs`, validasi file, penyimpanan ke storage `public`, dan tampilan gambar melalui URL publik.

---

## Ringkasan Task

| Task | Deskripsi | Lokasi Implementasi |
|---|---|---|
| **Task 1 — Add Image Field** | Tambah kolom nullable `image` pada tabel `programs` dan daftarkan di `$fillable` model `Program` | `database/migrations/2026_12_02_000001_add_image_to_programs_table.php`, `app/Models/Program.php` |
| **Task 2 — Build File Upload** | Form `multipart/form-data` dengan `<input type="file" name="image">`, disimpan via `$file->store('programs', 'public')` | `resources/views/programs/create.blade.php`, `_form.blade.php`, `app/Http/Controllers/ProgramController.php` |
| **Task 3 — Add File Validation** | Validasi `'image' => 'required\|image\|max:2048'` dengan pesan error Bahasa Indonesia | `app/Http/Controllers/ProgramController.php`, `lang/id/validation.php` |
| **Task 4 — Display Uploaded Image** | Menampilkan gambar menggunakan `asset('storage/' . $program->image)` dan symlink `public/storage` | `resources/views/programs/index.blade.php`, `show.blade.php`, `config/filesystems.php` |

---

## Cara Setup & Menjalankan

```bash
cd week12
composer install
cp .env.example .env
php artisan key:generate
php artisan jwt:secret
php artisan storage:link
```

Buat file SQLite (jika belum ada) lalu jalankan migrasi & seeder:

```bash
# Windows PowerShell
New-Item -ItemType File -Force database/database.sqlite

php artisan migrate --seed
php artisan serve
```

Buka `http://127.0.0.1:8000` (otomatis mengarah ke `/programs`).

---

## Menjalankan Pengujian

```bash
php artisan test
```
