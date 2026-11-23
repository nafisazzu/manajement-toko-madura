@extends('layouts.app')

@section('judul', 'Tambah Barang')

@section('konten')
  <section class="py-12">
    <div class="mx-auto w-[min(720px,100%-2.5rem)]">
      <a href="{{ route('barang.index') }}" class="text-sm font-semibold text-emerald-700 hover:underline">&larr; Kembali ke data barang</a>
      <h1 class="mt-3 text-2xl font-bold">Tambah Barang</h1>
      <p class="mt-1 text-slate-600">CREATE &mdash; form dikirim ke <code>BarangController@store</code>, divalidasi, lalu disimpan dengan <code>Barang::create()</code>.</p>

      <form action="{{ route('barang.store') }}" method="post" novalidate class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        @csrf
        @include('barang._form')
        <div class="mt-6 flex gap-2">
          <button class="rounded-lg bg-emerald-700 px-5 py-2.5 font-semibold text-white hover:bg-emerald-800">Simpan</button>
          <a href="{{ route('barang.index') }}" class="rounded-lg bg-slate-100 px-5 py-2.5 font-semibold text-slate-700 hover:bg-slate-200">Batal</a>
        </div>
      </form>
    </div>
  </section>
@endsection
