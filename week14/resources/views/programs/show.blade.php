@extends('layouts.app')

@php
  $ringkas = \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', (string) $program->description)), 155);
@endphp

@section('judul', $program->name)
@section('deskripsi', $ringkas !== '' ? $ringkas : 'Informasi program ' . $program->name . ' di Toko Madura.')
@section('og_type', 'article')
@if ($program->image)
  @section('og_image', $program->imageUrl())
@endif

@php
  // Dibangun di blok PHP agar kunci '@context' / '@type' tidak dianggap direktif Blade.
  $jsonLd = json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
      ['@type' => 'ListItem', 'position' => 1, 'name' => 'Program', 'item' => route('programs.index')],
      ['@type' => 'ListItem', 'position' => 2, 'name' => $program->name, 'item' => route('programs.show', $program)],
    ],
  ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);
@endphp

@push('head')
  {{-- Structured data: breadcrumb --}}
  <script type="application/ld+json">{!! $jsonLd !!}</script>
@endpush

@section('konten')
  <section class="py-12">
    <div class="mx-auto w-[min(860px,100%-2.5rem)]">
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <ol>
          <li><a href="{{ route('programs.index') }}">Program</a></li>
          <li aria-current="page">{{ $program->name }}</li>
        </ol>
      </nav>

      <article class="mt-4 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        @if ($program->image)
          <img
            src="{{ $program->imageUrl() }}"
            alt="{{ $program->imageAlt() }}"
            width="1200" height="675"
            loading="eager"
            fetchpriority="high"
            decoding="async"
            class="program-hero-img border-b border-slate-200"
          >
        @else
          <div class="flex h-56 items-center justify-center border-b border-slate-200 bg-slate-100 text-slate-700">
            Program ini belum memiliki gambar.
          </div>
        @endif

        <div class="p-6">
          <header>
            <h1 class="text-2xl font-bold text-slate-900">{{ $program->name }}</h1>
            <p class="mt-1 text-sm text-slate-500">
              Diperbarui <time datetime="{{ $program->updated_at->toDateString() }}">{{ $program->updated_at->translatedFormat('d F Y') }}</time>
            </p>
          </header>

          <section aria-labelledby="deskripsi-program" class="mt-4">
            <h2 id="deskripsi-program" class="text-lg font-semibold">Deskripsi Program</h2>
            <p class="mt-2 text-slate-700">{{ $program->description ?: 'Tidak ada deskripsi.' }}</p>
          </section>

          <div class="mt-6 flex flex-wrap gap-2">
            <a href="{{ route('programs.edit', $program) }}" rel="nofollow" class="rounded-lg bg-blue-600 px-4 py-2 font-semibold text-white hover:bg-blue-700">Edit Program</a>
            <form action="{{ route('programs.destroy', $program) }}" method="POST" onsubmit="return confirm(@js('Hapus program ' . $program->name . '?'))">
              @csrf
              @method('DELETE')
              <button type="submit" class="rounded-lg bg-red-600 px-4 py-2 font-semibold text-white hover:bg-red-700">Hapus Program</button>
            </form>
          </div>
        </div>
      </article>
    </div>
  </section>
@endsection
