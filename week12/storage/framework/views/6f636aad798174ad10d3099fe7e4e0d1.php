<div class="grid gap-4">
  <label class="block">
    <span class="mb-1 block text-sm font-semibold">Nama Program</span>
    <input
      type="text"
      name="name"
      value="<?php echo e(old('name', $program->name)); ?>"
      maxlength="255"
      placeholder="Contoh: Program Sembako Murah"
      class="input <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 bg-red-50 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
    >
    <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
      <span class="mt-1 block text-sm text-red-600"><?php echo e($message); ?></span>
    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
  </label>

  <label class="block">
    <span class="mb-1 block text-sm font-semibold">Deskripsi</span>
    <textarea
      name="description"
      rows="3"
      placeholder="Jelaskan detail program toko..."
      class="input <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 bg-red-50 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
    ><?php echo e(old('description', $program->description)); ?></textarea>
    <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
      <span class="mt-1 block text-sm text-red-600"><?php echo e($message); ?></span>
    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
  </label>

  <div class="block">
    <label for="image" class="mb-1 block text-sm font-semibold">
      Gambar Program <?php echo e($program->exists ? '(opsional saat edit)' : '(wajib, maks. 2048 KB)'); ?>

    </label>
    <input
      id="image"
      type="file"
      name="image"
      accept="image/*"
      class="input <?php $__errorArgs = ['image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 bg-red-50 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
    >
    <p class="mt-1 text-xs text-slate-500">Format yang didukung: JPG, JPEG, PNG, GIF, BMP, SVG, WEBP. Ukuran maksimal 2048 KB (2 MB).</p>
    <?php $__errorArgs = ['image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
      <span class="mt-1 block text-sm font-medium text-red-600"><?php echo e($message); ?></span>
    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

    <?php if($program->image): ?>
      <div class="mt-3 rounded-xl border border-slate-200 bg-slate-50 p-3">
        <p class="mb-2 text-xs font-semibold text-slate-600">Gambar saat ini:</p>
        <img
          src="<?php echo e(asset('storage/' . $program->image)); ?>"
          alt="<?php echo e($program->nama); ?>"
          class="max-h-40 rounded-lg border border-slate-200 object-cover"
        >
      </div>
    <?php endif; ?>
  </div>
</div>
<?php /**PATH C:\Users\USER\Downloads\toko-madura-web\manajement-toko-madura\week12\resources\views/programs/_form.blade.php ENDPATH**/ ?>