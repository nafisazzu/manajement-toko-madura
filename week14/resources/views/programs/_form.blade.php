<div class="grid gap-4">
  <label class="block">
    <span class="mb-1 block text-sm font-semibold">Nama Program</span>
    <input
      type="text"
      name="name"
      value="{{ old('name', $program->name) }}"
      maxlength="255"
      placeholder="Contoh: Program Sembako Murah"
      class="input @error('name') border-red-500 bg-red-50 @enderror"
    >
    @error('name')
      <span class="mt-1 block text-sm text-red-600">{{ $message }}</span>
    @enderror
  </label>

  <label class="block">
    <span class="mb-1 block text-sm font-semibold">Deskripsi</span>
    <textarea
      name="description"
      rows="3"
      placeholder="Jelaskan detail program toko..."
      class="input @error('description') border-red-500 bg-red-50 @enderror"
    >{{ old('description', $program->description) }}</textarea>
    @error('description')
      <span class="mt-1 block text-sm text-red-600">{{ $message }}</span>
    @enderror
  </label>

  <div class="block">
    <label for="image" class="mb-1 block text-sm font-semibold">
      Gambar Program {{ $program->exists ? '(opsional saat edit)' : '(wajib, maks. 2048 KB)' }}
    </label>
    <input
      id="image"
      type="file"
      name="image"
      accept="image/*"
      class="input @error('image') border-red-500 bg-red-50 @enderror"
    >
    <p class="mt-1 text-xs text-slate-500">Format yang didukung: JPG, JPEG, PNG, GIF, BMP, SVG, WEBP. Ukuran maksimal 2048 KB (2 MB).</p>
    @error('image')
      <span class="mt-1 block text-sm font-medium text-red-600">{{ $message }}</span>
    @enderror

    @if ($program->image)
      <div class="mt-3 rounded-xl border border-slate-200 bg-slate-50 p-3">
        <p class="mb-2 text-xs font-semibold text-slate-600">Gambar saat ini:</p>
        <img
          src="{{ asset('storage/' . $program->image) }}"
          alt="Gambar saat ini: {{ $program->name }}"
          class="max-h-40 rounded-lg border border-slate-200 object-cover"
        >
      </div>
    @endif
  </div>
</div>
