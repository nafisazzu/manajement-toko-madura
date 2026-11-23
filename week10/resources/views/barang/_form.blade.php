{{-- Form barang dipakai bersama oleh halaman create & edit --}}
@php
  $kategoriPilihan = ['Sembako', 'Makanan', 'Minuman', 'Kebutuhan Rumah', 'Rokok', 'Lainnya'];
@endphp
<div class="grid gap-4 sm:grid-cols-2">
  <label class="block">
    <span class="mb-1 block text-sm font-semibold">Kode barang</span>
    <input name="kode" value="{{ old('kode', $barang->kode) }}" maxlength="20" placeholder="BRG-010" class="input font-mono @error('kode') border-red-500 bg-red-50 @enderror">
    @error('kode') <span class="mt-1 block text-sm text-red-600">{{ $message }}</span> @enderror
  </label>
  <label class="block">
    <span class="mb-1 block text-sm font-semibold">Nama barang</span>
    <input name="nama" value="{{ old('nama', $barang->nama) }}" placeholder="Rokok Kretek 12" class="input @error('nama') border-red-500 bg-red-50 @enderror">
    @error('nama') <span class="mt-1 block text-sm text-red-600">{{ $message }}</span> @enderror
  </label>
  <label class="block">
    <span class="mb-1 block text-sm font-semibold">Kategori</span>
    <input name="kategori" value="{{ old('kategori', $barang->kategori) }}" maxlength="50" list="daftar-kategori" class="input @error('kategori') border-red-500 bg-red-50 @enderror">
    <datalist id="daftar-kategori">
      @foreach ($kategoriPilihan as $k) <option value="{{ $k }}"> @endforeach
    </datalist>
    @error('kategori') <span class="mt-1 block text-sm text-red-600">{{ $message }}</span> @enderror
  </label>
  <label class="block">
    <span class="mb-1 block text-sm font-semibold">Satuan</span>
    <input name="satuan" value="{{ old('satuan', $barang->satuan) }}" maxlength="20" placeholder="bungkus" class="input @error('satuan') border-red-500 bg-red-50 @enderror">
    @error('satuan') <span class="mt-1 block text-sm text-red-600">{{ $message }}</span> @enderror
  </label>
  <label class="block sm:col-span-2">
    <span class="mb-1 block text-sm font-semibold">Harga jual (Rp)</span>
    <input type="number" name="harga_jual" value="{{ old('harga_jual', $barang->harga_jual) }}" min="0" class="input @error('harga_jual') border-red-500 bg-red-50 @enderror">
    @error('harga_jual') <span class="mt-1 block text-sm text-red-600">{{ $message }}</span> @enderror
  </label>
</div>
