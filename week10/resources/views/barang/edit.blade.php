@extends('layouts.app')

@section('judul', 'Edit '.$barang->nama)

@section('konten')
  <section class="py-12">
    <div class="mx-auto w-[min(720px,100%-2.5rem)]">
      <a href="{{ route('barang.show', $barang) }}" class="text-sm font-semibold text-emerald-700 hover:underline">&larr; Kembali ke detail</a>
      <h1 class="mt-3 text-2xl font-bold">Edit Barang</h1>
      <p class="mt-1 text-slate-600">UPDATE &mdash; form dikirim ke <code>BarangController@update</code> (PUT), divalidasi, lalu disimpan dengan <code>$barang-&gt;update()</code>.</p>

      <form action="{{ route('barang.update', $barang) }}" method="post" novalidate class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        @csrf
        @method('PUT')
        @include('barang._form')
        <div class="mt-6 flex gap-2">
          <button class="rounded-lg bg-blue-600 px-5 py-2.5 font-semibold text-white hover:bg-blue-700">Update</button>
          <a href="{{ route('barang.show', $barang) }}" class="rounded-lg bg-slate-100 px-5 py-2.5 font-semibold text-slate-700 hover:bg-slate-200">Batal</a>
        </div>
      </form>
    </div>
  </section>
@endsection
