@extends('layouts.app')

@section('judul', 'Daftar Program Promo & Sembako')
@section('deskripsi', 'Daftar program Toko Madura: promo sembako murah, program loyalitas pelanggan, dan grosir mingguan. Lihat detail dan gambar tiap program.')

@section('konten')
  <section class="bg-linear-to-br from-emerald-950 to-emerald-700 pt-10 pb-12 text-white">
    <div class="mx-auto flex w-[min(1120px,100%-2.5rem)] flex-wrap items-center justify-between gap-6">
      <div>
        <p class="mb-3 inline-block rounded-full bg-yellow-400/20 px-3 py-1 text-sm font-semibold text-yellow-400">Week 14 &middot; SEO &amp; Frontend Optimization</p>
        <h1 class="text-[clamp(1.8rem,4vw,2.6rem)] leading-tight font-bold tracking-tight">Program Toko Madura</h1>
        <p class="mt-3 max-w-[56ch] text-lg text-emerald-100">
          Promo sembako murah, program loyalitas, dan grosir mingguan untuk pelanggan Toko Madura.
        </p>
      </div>
      <a href="{{ route('programs.create') }}" rel="nofollow" class="rounded-lg bg-yellow-400 px-5 py-3 font-bold text-emerald-950 shadow-sm hover:bg-yellow-300">+ Tambah Program</a>
    </div>
  </section>

  <section class="py-12">
    <div class="mx-auto w-[min(1120px,100%-2.5rem)]">
      <header class="mb-6 flex items-center justify-between gap-4">
        <div>
          <h2 class="text-2xl font-bold">Semua Program</h2>
          <p class="mt-1 text-slate-600">Total {{ $programs->count() }} program tersimpan di database.</p>
        </div>
      </header>

      @if ($programs->isEmpty())
        <div class="rounded-2xl border border-slate-200 bg-white p-8 text-center text-slate-500 shadow-sm">
          Belum ada program. <a href="{{ route('programs.create') }}" class="font-semibold text-emerald-700 underline">Tambah program pertama</a>.
        </div>
      @else
        <div class="program-grid">
          @foreach ($programs as $program)
            @php $pertama = $loop->first; @endphp
            <article class="flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
              @if ($program->image)
                <img
                  src="{{ $program->imageUrl() }}"
                  alt="{{ $program->imageAlt() }}"
                  width="640" height="480"
                  loading="{{ $pertama ? 'eager' : 'lazy' }}"
                  @if ($pertama) fetchpriority="high" @endif
                  decoding="async"
                  class="program-thumb border-b border-slate-200"
                >
              @else
                <div class="flex h-48 items-center justify-center border-b border-slate-200 bg-slate-100 text-sm text-slate-700">
                  Belum ada gambar
                </div>
              @endif

              <div class="flex flex-1 flex-col p-5">
                <h3 class="text-lg font-bold text-slate-900">
                  <a href="{{ route('programs.show', $program) }}" class="hover:underline">{{ $program->name }}</a>
                </h3>
                <p class="mt-2 flex-1 text-sm text-slate-600">{{ $program->description ?: 'Tidak ada deskripsi.' }}</p>

                <div class="mt-4 flex gap-2 border-t border-slate-100 pt-4">
                  <a href="{{ route('programs.show', $program) }}" class="btn-kecil bg-slate-100 text-slate-700 hover:bg-slate-200">Detail</a>
                  <a href="{{ route('programs.edit', $program) }}" rel="nofollow" class="btn-kecil bg-blue-600 text-white hover:bg-blue-700">Edit</a>
                  <form action="{{ route('programs.destroy', $program) }}" method="POST" onsubmit="return confirm(@js('Hapus program ' . $program->name . '?'))">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-kecil bg-red-600 text-white hover:bg-red-700">Hapus</button>
                  </form>
                </div>
              </div>
            </article>
          @endforeach
        </div>
      @endif
    </div>
  </section>
@endsection
