<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  {{-- SEO: title & description unik per halaman --}}
  @php
    // yieldContent() mengembalikan teks yang sudah di-escape; decode dulu agar {{ }} tidak double-escape (&amp;amp;).
    $ambil = fn (string $key, string $default = '') => html_entity_decode(trim($__env->yieldContent($key, $default)), ENT_QUOTES);
    $judulHalaman = $ambil('judul');
    $deskripsiHalaman = $ambil('deskripsi', 'Program promo, diskon sembako, dan loyalitas pelanggan Toko Madura.');
    $canonicalUrl = $ambil('canonical', url()->current());
    $ogImage = $ambil('og_image');
  @endphp
  <title>{{ $judulHalaman }} | Toko Madura</title>
  <meta name="description" content="{{ $deskripsiHalaman }}">
  <meta name="robots" content="@yield('robots', 'index, follow')">
  <link rel="canonical" href="{{ $canonicalUrl }}">
  <meta name="theme-color" content="#022c22">
  <link rel="icon" href="{{ asset('favicon.ico') }}">

  {{-- Open Graph & Twitter Card (snippet saat link dibagikan) --}}
  <meta property="og:site_name" content="Toko Madura">
  <meta property="og:locale" content="id_ID">
  <meta property="og:type" content="@yield('og_type', 'website')">
  <meta property="og:title" content="{{ $judulHalaman }} | Toko Madura">
  <meta property="og:description" content="{{ $deskripsiHalaman }}">
  <meta property="og:url" content="{{ $canonicalUrl }}">
  @if ($ogImage !== '')
    <meta property="og:image" content="{{ $ogImage }}">
    <meta name="twitter:card" content="summary_large_image">
  @else
    <meta name="twitter:card" content="summary">
  @endif

  <link rel="stylesheet" href="{{ asset('css/output.css') }}">
  <style>
    .skip-link { position: absolute; left: -9999px; top: 0; z-index: 50; background: #facc15; color: #022c22; padding: .5rem 1rem; font-weight: 700; }
    .skip-link:focus { left: 0; }
    /* aspect-ratio + width/height pada <img> mencegah layout shift (CLS) */
    .program-thumb { width: 100%; height: auto; aspect-ratio: 4 / 3; object-fit: cover; display: block; background: #f1f5f9; }
    .program-hero-img { width: 100%; height: auto; max-height: 24rem; aspect-ratio: 16 / 9; object-fit: cover; display: block; background: #f1f5f9; }
    .program-grid { display: grid; gap: 1.5rem; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); }
    .breadcrumb ol { display: flex; flex-wrap: wrap; gap: .4rem; list-style: none; margin: 0; padding: 0; font-size: .875rem; color: #475569; }
    .breadcrumb li + li::before { content: "/"; margin-right: .4rem; color: #94a3b8; }
    .breadcrumb a { color: #047857; font-weight: 600; }
    .breadcrumb a:hover { text-decoration: underline; }
  </style>
  @stack('head')
</head>
<body class="flex min-h-screen flex-col overflow-x-hidden bg-slate-50 font-sans leading-relaxed text-slate-900">
  <a href="#konten" class="skip-link">Lompat ke konten utama</a>

  <header class="sticky top-0 z-20 bg-emerald-950 text-white shadow-lg">
    <div class="mx-auto flex min-h-16 w-[min(1120px,100%-2.5rem)] flex-wrap items-center justify-between gap-2 py-2 md:py-0">
      <a href="{{ route('programs.index') }}" class="flex items-center gap-2.5">
        <span class="grid size-[38px] place-items-center rounded-[10px] bg-yellow-400 font-extrabold tracking-tight text-emerald-950" aria-hidden="true">TM</span>
        <span class="text-xl">Toko<strong class="text-yellow-400">Madura</strong></span>
      </a>
      <nav aria-label="Navigasi utama" class="w-full md:w-auto">
        <ul class="flex gap-1 overflow-x-auto">
          <li><a href="{{ route('programs.index') }}" class="block rounded-lg px-3 py-2 font-medium whitespace-nowrap text-emerald-100 hover:bg-white/10 hover:text-white">Daftar Program</a></li>
          <li><a href="{{ route('programs.create') }}" rel="nofollow" class="block rounded-lg bg-yellow-400 px-3 py-2 font-bold whitespace-nowrap text-emerald-950 hover:bg-yellow-300">+ Tambah Program</a></li>
        </ul>
      </nav>
    </div>
  </header>

  @if (session('sukses'))
    <div class="mx-auto mt-4 w-[min(1120px,100%-2.5rem)]">
      <p role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 font-medium text-emerald-800">✓ {{ session('sukses') }}</p>
    </div>
  @endif

  @if ($errors->any())
    <div class="mx-auto mt-4 w-[min(1120px,100%-2.5rem)]">
      <div role="alert" class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 font-medium text-red-700">
        <p>✕ Upload atau data gagal diproses:</p>
        <ul class="mt-1 list-disc pl-6 text-sm">
          @foreach ($errors->all() as $pesan)
            <li>{{ $pesan }}</li>
          @endforeach
        </ul>
      </div>
    </div>
  @endif

  <main id="konten" class="flex-1">
    @yield('konten')
  </main>

  <footer class="bg-emerald-950 py-6 text-sm text-emerald-200">
    <div class="mx-auto flex w-[min(1120px,100%-2.5rem)] flex-wrap items-center justify-between gap-3">
      <p>&copy; {{ date('Y') }} Toko Madura &middot; Praktikum Pemrograman Web &middot; Week 14 SEO &amp; Frontend Optimization</p>
      <p>Dibuat oleh Nafis &middot; Teknik Informatika UMM</p>
    </div>
  </footer>
</body>
</html>
