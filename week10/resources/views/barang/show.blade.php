@extends('layouts.app')

@section('judul', $barang->nama)

@section('konten')
  @php $status = $barang->statusStok(); $stok = $barang->stok(); @endphp
  <section class="py-12">
    <div class="mx-auto w-[min(1120px,100%-2.5rem)]">
      <a href="{{ route('barang.index') }}" class="text-sm font-semibold text-emerald-700 hover:underline">&larr; Kembali ke data barang</a>

      <div class="mt-4 grid gap-6 lg:grid-cols-[1.4fr_1fr]">
        {{-- Info barang --}}
        <div>
          <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex flex-wrap items-start justify-between gap-3">
              <div>
                <p class="font-mono text-sm text-slate-500">{{ $barang->kode }} &middot; {{ $barang->kategori }}</p>
                <h1 class="text-2xl font-bold">{{ $barang->nama }}</h1>
              </div>
              <span class="badge {{ $status['kelas'] }}">{{ $status['label'] }}</span>
            </div>
            <dl class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-3">
              <div class="rounded-xl bg-slate-50 p-4"><dt class="text-sm text-slate-500">Stok</dt><dd class="text-2xl font-extrabold">{{ $stok }} <span class="text-sm font-medium text-slate-500">{{ $barang->satuan }}</span></dd></div>
              <div class="rounded-xl bg-slate-50 p-4"><dt class="text-sm text-slate-500">Harga jual</dt><dd class="text-2xl font-extrabold">{{ $barang->hargaFormat() }}</dd></div>
              <div class="rounded-xl bg-slate-50 p-4"><dt class="text-sm text-slate-500">Transaksi</dt><dd class="text-2xl font-extrabold">{{ $transaksis->count() }}</dd></div>
            </dl>
            <div class="mt-5 flex flex-wrap gap-2">
              <a href="{{ route('barang.edit', $barang) }}" class="rounded-lg bg-blue-600 px-4 py-2 font-semibold text-white hover:bg-blue-700">Edit barang</a>
              <form action="{{ route('barang.destroy', $barang) }}" method="post" onsubmit="return confirm(@js('Hapus '.$barang->nama.' beserta semua transaksinya?'))">
                @csrf
                @method('DELETE')
                <button class="rounded-lg bg-red-600 px-4 py-2 font-semibold text-white hover:bg-red-700">Hapus barang</button>
              </form>
            </div>
          </div>

          {{-- Riwayat transaksi barang ini: $barang->transaksis --}}
          <h2 class="mt-8 mb-3 text-xl font-bold">Riwayat Barang Masuk &amp; Keluar</h2>
          <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <table class="w-full border-collapse">
              <thead class="hidden bg-emerald-50 text-left text-xs tracking-wide text-emerald-950 uppercase md:table-header-group">
                <tr><th class="px-4 py-3">Tanggal</th><th class="px-4 py-3">Jenis</th><th class="px-4 py-3">Jumlah</th><th class="px-4 py-3">Keterangan</th><th class="px-4 py-3">Aksi</th></tr>
              </thead>
              <tbody class="block md:table-row-group">
                @forelse ($transaksis as $t)
                  <tr class="baris">
                    <td class="sel" data-label="Tanggal">{{ $t->tanggalFormat() }}</td>
                    <td class="sel" data-label="Jenis"><span class="badge {{ $t->isMasuk() ? 'badge-aman' : 'badge-habis' }}">{{ $t->isMasuk() ? 'Masuk' : 'Keluar' }}</span></td>
                    <td class="sel font-bold {{ $t->isMasuk() ? 'text-emerald-700' : 'text-red-600' }}" data-label="Jumlah">{{ $t->isMasuk() ? '+' : '−' }}{{ $t->jumlah }} {{ $barang->satuan }}</td>
                    <td class="sel" data-label="Keterangan">{{ $t->keterangan ?? '-' }}</td>
                    <td class="sel" data-label="Aksi">
                      <form action="{{ route('transaksi.destroy', $t) }}" method="post" onsubmit="return confirm('Hapus transaksi ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn-kecil bg-red-600 text-white hover:bg-red-700">Hapus</button>
                      </form>
                    </td>
                  </tr>
                @empty
                  <tr class="block md:table-row"><td colspan="5" class="block px-4 py-6 text-center text-slate-500 md:table-cell">Belum ada transaksi untuk barang ini.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>

        {{-- Form catat transaksi --}}
        <aside>
          <form action="{{ route('transaksi.store', $barang) }}" method="post" class="sticky top-24 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            @csrf
            <h2 class="text-xl font-bold">Catat Transaksi</h2>
            <p class="mt-1 text-sm text-slate-600">Barang keluar ditolak jika melebihi stok ({{ $stok }} {{ $barang->satuan }}).</p>

            <fieldset class="mt-4 grid grid-cols-2 gap-2">
              <legend class="sr-only">Jenis transaksi</legend>
              @foreach (['masuk' => 'Barang masuk', 'keluar' => 'Barang keluar'] as $nilai => $label)
                <label class="flex cursor-pointer items-center gap-2 rounded-lg border border-slate-300 px-3 py-2.5 has-checked:border-emerald-600 has-checked:bg-emerald-50">
                  <input type="radio" name="jenis" value="{{ $nilai }}" @checked(old('jenis', 'masuk') === $nilai) class="accent-emerald-700">
                  <span class="font-semibold">{{ $label }}</span>
                </label>
              @endforeach
            </fieldset>

            <div class="mt-4 grid gap-4">
              <label class="block">
                <span class="mb-1 block text-sm font-semibold">Tanggal</span>
                <input type="date" name="tanggal" value="{{ old('tanggal', now()->toDateString()) }}" required class="input">
              </label>
              <div class="grid grid-cols-2 gap-3">
                <label class="block">
                  <span class="mb-1 block text-sm font-semibold">Jumlah ({{ $barang->satuan }})</span>
                  <input type="number" name="jumlah" value="{{ old('jumlah') }}" required min="1" class="input">
                  @error('jumlah') <span class="mt-1 block text-sm text-red-600">{{ $message }}</span> @enderror
                </label>
                <label class="block">
                  <span class="mb-1 block text-sm font-semibold">Harga / satuan</span>
                  <input type="number" name="harga" value="{{ old('harga', $barang->harga_jual) }}" required min="0" class="input">
                </label>
              </div>
              <label class="block">
                <span class="mb-1 block text-sm font-semibold">Keterangan</span>
                <input name="keterangan" value="{{ old('keterangan') }}" maxlength="100" placeholder="Supplier / Penjualan / Barang rusak" class="input">
              </label>
            </div>
            <button class="mt-5 w-full rounded-lg bg-emerald-700 px-5 py-2.5 font-semibold text-white hover:bg-emerald-800">Simpan transaksi</button>
          </form>
        </aside>
      </div>
    </div>
  </section>
@endsection
