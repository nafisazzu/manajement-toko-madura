@extends('layouts.app')

@section('judul', $program->name)

@section('konten')
  <section class="py-12">
    <div class="mx-auto w-[min(860px,100%-2.5rem)]">
      <a href="{{ route('programs.index') }}" class="text-sm font-semibold text-emerald-700 hover:underline">&larr; Kembali ke daftar program</a>

      <article class="mt-4 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        @if ($program->image)
          <img
            src="{{ asset('storage/' . $program->image) }}"
            alt="{{ $program->nama }}"
            class="program-hero-img border-b border-slate-200"
          >
        @else
          <div class="flex h-56 items-center justify-center border-b border-slate-200 bg-slate-100 text-slate-500">
            Program ini belum memiliki gambar.
          </div>
        @endif

        <div class="p-6">
          <h1 class="text-2xl font-bold text-slate-900">{{ $program->name }}</h1>
          <p class="mt-3 text-slate-700">{{ $program->description ?: 'Tidak ada deskripsi.' }}</p>

          @if ($program->image)
            <dl class="mt-5 grid gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm sm:grid-cols-2">
              <div>
                <dt class="text-slate-500">Path di database</dt>
                <dd class="mt-1 font-mono font-semibold text-slate-800">{{ $program->image }}</dd>
              </div>
              <div>
                <dt class="text-slate-500">URL publik</dt>
                <dd class="mt-1 truncate font-mono text-emerald-700">
                  <a href="{{ asset('storage/' . $program->image) }}" target="_blank" rel="noopener" class="underline">{{ asset('storage/' . $program->image) }}</a>
                </dd>
              </div>
            </dl>
          @endif

          <div class="mt-6 flex flex-wrap gap-2">
            <a href="{{ route('programs.edit', $program) }}" class="rounded-lg bg-blue-600 px-4 py-2 font-semibold text-white hover:bg-blue-700">Edit Program</a>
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
