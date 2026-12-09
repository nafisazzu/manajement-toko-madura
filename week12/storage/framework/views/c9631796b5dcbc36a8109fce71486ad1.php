<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $__env->yieldContent('judul'); ?> — Toko Madura</title>
  <link rel="stylesheet" href="<?php echo e(asset('css/output.css')); ?>">
  <style>
    .program-thumb {
      width: 100%;
      height: 12rem;
      object-fit: cover;
      display: block;
    }
    .program-hero-img {
      width: 100%;
      max-height: 24rem;
      object-fit: cover;
      display: block;
    }
    .program-grid {
      display: grid;
      gap: 1.5rem;
      grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    }
  </style>
</head>
<body class="flex min-h-screen flex-col overflow-x-hidden bg-slate-50 font-sans leading-relaxed text-slate-900">

  <header class="sticky top-0 z-20 bg-emerald-950 text-white shadow-lg">
    <div class="mx-auto flex min-h-16 w-[min(1120px,100%-2.5rem)] flex-wrap items-center justify-between gap-2 py-2 md:py-0">
      <a href="<?php echo e(route('programs.index')); ?>" class="flex items-center gap-2.5">
        <span class="grid size-[38px] place-items-center rounded-[10px] bg-yellow-400 font-extrabold tracking-tight text-emerald-950" aria-hidden="true">TM</span>
        <span class="text-xl">Toko<strong class="text-yellow-400">Madura</strong></span>
      </a>
      <nav aria-label="Navigasi utama" class="w-full md:w-auto">
        <ul class="flex gap-1 overflow-x-auto">
          <li><a href="<?php echo e(route('programs.index')); ?>" class="block rounded-lg px-3 py-2 font-medium whitespace-nowrap text-emerald-100 hover:bg-white/10 hover:text-white">Daftar Program</a></li>
          <li><a href="<?php echo e(route('programs.create')); ?>" class="block rounded-lg bg-yellow-400 px-3 py-2 font-bold whitespace-nowrap text-emerald-950 hover:bg-yellow-300">+ Tambah Program</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <?php if(session('sukses')): ?>
    <div class="mx-auto mt-4 w-[min(1120px,100%-2.5rem)]">
      <p role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 font-medium text-emerald-800">✓ <?php echo e(session('sukses')); ?></p>
    </div>
  <?php endif; ?>

  <?php if($errors->any()): ?>
    <div class="mx-auto mt-4 w-[min(1120px,100%-2.5rem)]">
      <div role="alert" class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 font-medium text-red-700">
        <p>✕ Upload atau data gagal diproses:</p>
        <ul class="mt-1 list-disc pl-6 text-sm">
          <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pesan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li><?php echo e($pesan); ?></li>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
      </div>
    </div>
  <?php endif; ?>

  <main class="flex-1">
    <?php echo $__env->yieldContent('konten'); ?>
  </main>

  <footer class="bg-emerald-950 py-6 text-sm text-emerald-200">
    <div class="mx-auto flex w-[min(1120px,100%-2.5rem)] flex-wrap items-center justify-between gap-3">
      <p>&copy; <?php echo e(date('Y')); ?> Toko Madura &middot; Praktikum Pemrograman Web &middot; Week 12 File Upload &amp; Storage</p>
      <p>Dibuat oleh Nafis &middot; Teknik Informatika UMM</p>
    </div>
  </footer>
</body>
</html>
<?php /**PATH C:\Users\USER\Downloads\toko-madura-web\manajement-toko-madura\week12\resources\views/layouts/app.blade.php ENDPATH**/ ?>