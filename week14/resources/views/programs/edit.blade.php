@extends('layouts.app')

@section('judul', 'Edit ' . $program->name)
@section('robots', 'noindex, nofollow')

@section('konten')
  <section class="py-12">
    <div class="mx-auto w-[min(720px,100%-2.5rem)]">
      <a href="{{ route('programs.show', $program) }}" class="text-sm font-semibold text-emerald-700 hover:underline">&larr; Kembali ke detail program</a>
      <h1 class="mt-3 text-2xl font-bold">Edit Program</h1>
      <p class="mt-1 text-slate-600">Perbarui data atau unggah gambar baru melalui <code>multipart/form-data</code>.</p>

      <form action="{{ route('programs.update', $program) }}" method="POST" enctype="multipart/form-data" novalidate class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        @csrf
        @method('PUT')
        @include('programs._form')
        <div class="mt-6 flex gap-2">
          <button type="submit" class="rounded-lg bg-blue-600 px-5 py-2.5 font-semibold text-white hover:bg-blue-700">Update Program</button>
          <a href="{{ route('programs.show', $program) }}" class="rounded-lg bg-slate-100 px-5 py-2.5 font-semibold text-slate-700 hover:bg-slate-200">Batal</a>
        </div>
      </form>
    </div>
  </section>
@endsection
