# Week 14 — SEO & Frontend Optimization (Toko Madura)

Melanjutkan Week 13 (Laravel API + frontend). Fokus Sprint 12: halaman program dibuat mudah ditemukan search engine dan ringan dimuat. Contoh *PresidentKu* di slide diganti tema **Toko Madura**.

> **Catatan arsitektur:** frontend `frontend/` (port 3000) dirender di browser dan butuh login, jadi tidak cocok untuk diindeks → diberi `noindex` dan hanya dioptimalkan dasar (title, description, semantic HTML, alt, ukuran gambar). Halaman publik yang diindeks adalah halaman **Laravel server-rendered** `/program` dan `/program/{slug}`; seluruh optimasi SEO utama ada di sana. Data dikelola lewat API yang sama dengan Week 13.

## Pemetaan Task (Sprint 12)

| Task slide | Implementasi |
|---|---|
| **Title & meta description** | `resources/views/layouts/app.blade.php` menyediakan `<title>`, `meta description`, `canonical`, `robots`, Open Graph & Twitter Card. Tiap halaman mengisi `@section('judul')` & `@section('deskripsi')` sendiri; detail program memakai 155 karakter pertama deskripsi. |
| **Heading & semantic HTML** | Satu `<h1>` per halaman, hierarki `h1 → h2 → h3`; `<header>`, `<nav aria-label>`, `<main id="konten">`, `<article>`, `<section>`, `<footer>`, `<time>`, breadcrumb `<nav><ol>`; skip link "Lompat ke konten utama". |
| **URL deskriptif** | Kolom `slug` (migration `2026_12_16_000001_add_slug_to_programs_table.php`). URL: `/program`, `/program/program-sembako-murah`, `/program/tambah`, `/program/{slug}/ubah`. Slug unik, dibuat sekali dan **tidak berubah** saat nama diedit. |
| **Redirect saat URL berubah** | `/` → `/program`, `/programs` → `/program`, `/programs/{id}` → `/program/{slug}` (semua **301**). |
| **Gambar & alt text** | `app/Support/ImageOptimizer.php`: unggahan JPG/PNG/WEBP/BMP diperkecil (maks. 1200 px) dan dikonversi ke **WebP** kualitas 80 (SVG/GIF disimpan apa adanya). `<img>` punya `alt` deskriptif ("Gambar program … Toko Madura"), `width`/`height`, `aspect-ratio` CSS, `decoding="async"`; gambar pertama `loading="eager"` + `fetchpriority="high"` (kandidat LCP), sisanya `loading="lazy"`. |
| **sitemap.xml** | `GET /sitemap.xml` (dinamis dari database, lengkap dengan `lastmod`). |
| **robots.txt** | `GET /robots.txt` (dinamis): `Allow: /`, blok `/api/`, `/program/tambah`, `/program/*/ubah`, plus baris `Sitemap:`. Robots.txt **bukan** keamanan. |
| **Canonical** | `<link rel="canonical">` di setiap halaman (tanpa query string). Halaman form memakai `noindex, nofollow`. |
| **HTTPS** | `AppServiceProvider` memanggil `URL::forceScheme('https')` saat `APP_ENV=production` (canonical, sitemap, asset ikut https). Di server set `APP_URL=https://domain-anda` dan arahkan HTTP→HTTPS di web server/hosting. |
| **Structured data** | JSON-LD `BreadcrumbList` pada halaman detail. |
| **Performa** | CSS Tailwind hasil build (±22 KB), tanpa JavaScript di halaman publik, gambar WebP + lazy-load, tanpa layout shift. |

## Cara Menjalankan

```bash
cd week14
composer install
cp .env.example .env
php artisan key:generate
php artisan jwt:secret
touch database/database.sqlite      # PowerShell: New-Item -ItemType File -Force database/database.sqlite
php artisan migrate --seed          # migration slug juga mengisi slug data lama
php artisan storage:link
php artisan serve --host=localhost --port=8000

# terminal lain (frontend API, opsional)
php -S localhost:3000 -t frontend
```

Halaman publik: **http://localhost:8000/program** · frontend API: **http://localhost:3000** (`admin@tokomadura.com` / `password123`).

## Verifikasi (Audit Checklist)

Hasil pengujian di workspace (Lighthouse 12, Chrome headless, `/program/{slug}` dengan 1 gambar):

| Kategori | Skor |
|---|---|
| Performance | 100 (LCP 1,4 s, CLS 0, TBT 0 ms) |
| Accessibility | 100 |
| Best Practices | 100 |
| SEO | 100 |

> Itu pengujian lokal tanpa jaringan nyata; ulangi di komputer Anda: Chrome DevTools → **Lighthouse** → Analyze page load (screenshot untuk bukti tugas). Jalankan juga setelah deploy untuk memeriksa HTTPS.

- [x] Title unik dan relevan
- [x] Meta description sesuai konten
- [x] Heading terstruktur (satu `h1`)
- [x] Semantic HTML digunakan
- [x] URL mudah dibaca (`/program/{slug}`)
- [x] Alt text gambar tersedia
- [x] Sitemap & robots.txt diperiksa (`/sitemap.xml`, `/robots.txt`)
- [x] Canonical & HTTPS diperiksa (HTTPS aktif di production)
- [x] Gambar dan aset dioptimalkan (WebP, resize, lazy-load)
- [x] Performa diuji (Lighthouse)

Cek cepat dari terminal:
```bash
curl -s http://localhost:8000/program/program-sembako-murah | grep -E "<title>|description|canonical"
curl -i http://localhost:8000/sitemap.xml
curl http://localhost:8000/robots.txt
curl -I http://localhost:8000/programs/1     # 301 -> /program/program-sembako-murah
```

Pengujian otomatis: `tests/Feature/SeoTest.php` (slug, title/description/canonical, noindex, sitemap, robots, redirect 301) dan `tests/Feature/ProgramImageUploadTest.php` (alt text diperbarui). Jalankan dengan `php artisan test` setelah `composer install` (dengan dev dependencies).

## Definition of Done
- [x] Metadata sesuai isi halaman
- [x] Struktur HTML dapat ditinjau
- [x] Halaman program menggunakan data API/database yang sama (frontend memakai API, halaman publik memakai model yang sama)
- [x] Aset dan performa telah diperiksa
- [ ] Commit & push:
```bash
git add .
git commit -m "optimize SEO and frontend"
git push
```

Next: Week 15 — Deployment.
