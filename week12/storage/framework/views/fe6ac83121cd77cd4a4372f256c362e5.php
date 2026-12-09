<?php $__env->startSection('judul', 'Daftar Program'); ?>

<?php $__env->startSection('konten'); ?>
  <section class="bg-linear-to-br from-emerald-950 to-emerald-700 pt-10 pb-12 text-white">
    <div class="mx-auto flex w-[min(1120px,100%-2.5rem)] flex-wrap items-center justify-between gap-6">
      <div>
        <p class="mb-3 inline-block rounded-full bg-yellow-400/20 px-3 py-1 text-sm font-semibold text-yellow-400">Week 12 &middot; File Upload &amp; Storage</p>
        <h1 class="text-[clamp(1.8rem,4vw,2.6rem)] leading-tight font-bold tracking-tight">Program Toko Madura</h1>
        <p class="mt-3 max-w-[56ch] text-lg text-emerald-100">
          Kelola program promosi toko lengkap dengan upload gambar ke <code class="rounded bg-white/10 px-1">storage/app/public/programs</code> dan tampilan publik melalui <code class="rounded bg-white/10 px-1">asset('storage/...')</code>.
        </p>
      </div>
      <a href="<?php echo e(route('programs.create')); ?>" class="rounded-lg bg-yellow-400 px-5 py-3 font-bold text-emerald-950 shadow-sm hover:bg-yellow-300">+ Tambah Program</a>
    </div>
  </section>

  <section class="py-12">
    <div class="mx-auto w-[min(1120px,100%-2.5rem)]">
      <header class="mb-6 flex items-center justify-between gap-4">
        <div>
          <h2 class="text-2xl font-bold">Semua Program</h2>
          <p class="mt-1 text-slate-600">Total <?php echo e($programs->count()); ?> program tersimpan di database.</p>
        </div>
      </header>

      <?php if($programs->isEmpty()): ?>
        <div class="rounded-2xl border border-slate-200 bg-white p-8 text-center text-slate-500 shadow-sm">
          Belum ada program. <a href="<?php echo e(route('programs.create')); ?>" class="font-semibold text-emerald-700 underline">Tambah program pertama</a>.
        </div>
      <?php else: ?>
        <div class="program-grid">
          <?php $__currentLoopData = $programs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $program): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <article class="flex flex-col overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
              <?php if($program->image): ?>
                <img
                  src="<?php echo e(asset('storage/' . $program->image)); ?>"
                  alt="<?php echo e($program->nama); ?>"
                  class="program-thumb border-b border-slate-200"
                >
              <?php else: ?>
                <div class="flex h-48 items-center justify-center border-b border-slate-200 bg-slate-100 text-sm text-slate-500">
                  Belum ada gambar
                </div>
              <?php endif; ?>

              <div class="flex flex-1 flex-col p-5">
                <h3 class="text-lg font-bold text-slate-900">
                  <a href="<?php echo e(route('programs.show', $program)); ?>" class="hover:underline"><?php echo e($program->name); ?></a>
                </h3>
                <p class="mt-2 flex-1 text-sm text-slate-600"><?php echo e($program->description ?: 'Tidak ada deskripsi.'); ?></p>

                <?php if($program->image): ?>
                  <p class="mt-3 truncate font-mono text-xs text-slate-500"><?php echo e($program->image); ?></p>
                <?php endif; ?>

                <div class="mt-4 flex gap-2 border-t border-slate-100 pt-4">
                  <a href="<?php echo e(route('programs.show', $program)); ?>" class="btn-kecil bg-slate-100 text-slate-700 hover:bg-slate-200">Detail</a>
                  <a href="<?php echo e(route('programs.edit', $program)); ?>" class="btn-kecil bg-blue-600 text-white hover:bg-blue-700">Edit</a>
                  <form action="<?php echo e(route('programs.destroy', $program)); ?>" method="POST" onsubmit="return confirm(<?php echo \Illuminate\Support\Js::from('Hapus program ' . $program->name . '?')->toHtml() ?>)">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="btn-kecil bg-red-600 text-white hover:bg-red-700">Hapus</button>
                  </form>
                </div>
              </div>
            </article>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
      <?php endif; ?>
    </div>
  </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\USER\Downloads\toko-madura-web\manajement-toko-madura\week12\resources\views/programs/index.blade.php ENDPATH**/ ?>