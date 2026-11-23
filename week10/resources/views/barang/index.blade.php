@extends('layouts.app')

@section('judul', 'Data Barang')

@section('konten')
  {{-- ===== RINGKASAN: semua angka dihitung dari database ===== --}}
  <section class="bg-linear-to-br from-emerald-950 to-emerald-700 pt-10 pb-12 text-white">
    <div class="mx-auto grid w-[min(1120px,100%-2.5rem)] items-center gap-8 lg:grid-cols-[1.2fr_1fr]">
      <div>
        <p class="mb-4 inline-block rounded-full bg-yellow-400/20 px-3 py-1 text-sm font-semibold text-yellow-400">Sprint 08 &middot; Controller, Routing &amp; Validation</p>
        <h1 class="text-[clamp(1.8rem,4vw,2.6rem)] leading-tight font-bold tracking-tight">Kelola data barang Toko Madura</h1>
        <p class="mt-4 max-w-[52ch] text-lg text-emerald-100">
          Setiap request lewat <code class="rounded bg-white/10 px-1">Route</code> &rarr; <code class="rounded bg-white/10 px-1">BarangController</code> &rarr; validasi &rarr; Eloquent.
          Data yang sama juga tersedia sebagai JSON di <a href="{{ url('/api/barangs') }}" class="font-semibold text-yellow-300 underline">/api/barangs</a>.
        </p>
      </div>
      <dl class="grid grid-cols-2 gap-3 rounded-2xl bg-white p-5 text-slate-900 shadow-xl">
        <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
          <dt class="text-sm text-slate-500">Jenis barang</dt>
          <dd class="mt-1 text-3xl font-extrabold">{{ $jumlahBarang }}</dd>
        </div>
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4">
          <dt class="text-sm text-slate-500">Total masuk</dt>
          <dd class="mt-1 text-3xl font-extrabold text-emerald-700">{{ $totalMasuk }}</dd>
        </div>
        <div class="rounded-xl border border-red-200 bg-red-50 p-4">
          <dt class="text-sm text-slate-500">Total keluar</dt>
          <dd class="mt-1 text-3xl font-extrabold text-red-600">{{ $totalKeluar }}</dd>
        </div>
        <div class="rounded-xl border border-amber-200 bg-amber-50 p-4">
          <dt class="text-sm text-slate-500">Perlu kulakan</dt>
          <dd class="mt-1 text-3xl font-extrabold text-amber-600">{{ $perluKulakan }}</dd>
        </div>
      </dl>
    </div>
  </section>

  {{-- ===== READ: tabel barang ===== --}}
  <section id="stok" class="py-12">
    <div class="mx-auto w-[min(1120px,100%-2.5rem)]">
      <header class="mb-6 flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
        <div>
          <h2 class="text-2xl font-bold">Data Barang</h2>
          <p class="mt-1 text-slate-600">Stok = total barang masuk &minus; total barang keluar (dihitung database).</p>
        </div>
        <div class="flex flex-col gap-2 sm:flex-row md:w-[30rem]">
          <form action="{{ route('barang.index') }}" method="get" class="flex flex-1 gap-2">
            <label class="flex-1">
              <span class="sr-only">Cari barang</span>
              <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama, kode, kategori…" class="input">
            </label>
            <button class="rounded-lg bg-emerald-700 px-4 font-semibold text-white hover:bg-emerald-800">Cari</button>
          </form>
          <a href="{{ route('barang.create') }}" class="rounded-lg bg-yellow-400 px-4 py-2.5 text-center font-bold text-emerald-950 hover:bg-yellow-300">+ Tambah Barang</a>
        </div>
      </header>

      @if ($q !== '')
        <p class="mb-3 text-sm text-slate-600">
          Hasil pencarian "<strong>{{ $q }}</strong>": {{ $daftarBarang->count() }} barang.
          <a href="{{ route('barang.index') }}" class="font-semibold text-emerald-700 underline">Hapus pencarian</a>
        </p>
      @endif

      <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <table class="w-full border-collapse">
          <thead class="hidden bg-emerald-50 text-left text-xs tracking-wide text-emerald-950 uppercase md:table-header-group">
            <tr>
              <th class="px-4 py-3">No</th><th class="px-4 py-3">Kode</th><th class="px-4 py-3">Nama Barang</th>
              <th class="px-4 py-3">Kategori</th><th class="px-4 py-3">Stok</th><th class="px-4 py-3">Harga Jual</th>
              <th class="px-4 py-3">Status</th><th class="px-4 py-3">Aksi</th>
            </tr>
          </thead>
          <tbody class="block md:table-row-group">
            @forelse ($daftarBarang as $barang)
              @php $status = $barang->statusStok(); @endphp
              <tr class="baris">
                <td class="sel" data-label="No">{{ $loop->iteration }}</td>
                <td class="sel font-mono text-sm" data-label="Kode">{{ $barang->kode }}</td>
                <td class="sel font-semibold" data-label="Nama"><a href="{{ route('barang.show', $barang) }}" class="hover:underline">{{ $barang->nama }}</a></td>
                <td class="sel" data-label="Kategori">{{ $barang->kategori }}</td>
                <td class="sel" data-label="Stok">{{ $barang->stok() }} {{ $barang->satuan }}</td>
                <td class="sel" data-label="Harga">{{ $barang->hargaFormat() }}</td>
                <td class="sel" data-label="Status"><span class="badge {{ $status['kelas'] }}">{{ $status['label'] }}</span></td>
                <td class="sel" data-label="Aksi">
                  <div class="flex justify-end gap-1.5 md:justify-start">
                    <a href="{{ route('barang.show', $barang) }}" class="btn-kecil bg-slate-100 text-slate-700 hover:bg-slate-200">Detail</a>
                    <a href="{{ route('barang.edit', $barang) }}" class="btn-kecil bg-blue-600 text-white hover:bg-blue-700">Edit</a>
                    <form action="{{ route('barang.destroy', $barang) }}" method="post" onsubmit="return confirm(@js('Hapus '.$barang->nama.' beserta semua transaksinya?'))">
                      @csrf
                      @method('DELETE')
                      <button class="btn-kecil bg-red-600 text-white hover:bg-red-700">Hapus</button>
                    </form>
                  </div>
                </td>
              </tr>
            @empty
              <tr class="block md:table-row">
                <td colspan="8" class="block px-4 py-8 text-center text-slate-500 md:table-cell">
                  Belum ada data barang. <a href="{{ route('barang.create') }}" class="font-semibold text-emerald-700 underline">Tambah barang pertama</a>.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </section>

  {{-- ===== READ: riwayat transaksi terbaru (relasi transaksi -> barang) ===== --}}
  <section id="riwayat" class="bg-white py-12">
    <div class="mx-auto w-[min(1120px,100%-2.5rem)]">
      <header class="mb-6">
        <h2 class="text-2xl font-bold">Riwayat Terbaru</h2>
        <p class="mt-1 text-slate-600">8 transaksi barang masuk &amp; keluar terakhir. Catat transaksi baru dari halaman detail barang.</p>
      </header>
      <ul class="divide-y divide-slate-200 overflow-hidden rounded-2xl border border-slate-200">
        @forelse ($riwayat as $t)
          <li class="flex flex-wrap items-center justify-between gap-2 px-4 py-3">
            <div>
              <span class="badge {{ $t->isMasuk() ? 'badge-aman' : 'badge-habis' }}">{{ $t->isMasuk() ? 'Masuk' : 'Keluar' }}</span>
              <a href="{{ route('barang.show', $t->barang) }}" class="ml-2 font-semibold hover:underline">{{ $t->barang->nama }}</a>
              <span class="text-sm text-slate-500">&middot; {{ $t->keterangan }}</span>
            </div>
            <div class="text-sm">
              <span class="font-bold {{ $t->isMasuk() ? 'text-emerald-700' : 'text-red-600' }}">{{ $t->isMasuk() ? '+' : '−' }}{{ $t->jumlah }} {{ $t->barang->satuan }}</span>
              <span class="ml-2 text-slate-500">{{ $t->tanggalFormat() }}</span>
            </div>
          </li>
        @empty
          <li class="px-4 py-6 text-center text-slate-500">Belum ada transaksi.</li>
        @endforelse
      </ul>
    </div>
  </section>
@endsection
