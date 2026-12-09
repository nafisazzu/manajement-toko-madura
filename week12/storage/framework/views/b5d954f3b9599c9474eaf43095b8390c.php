<?php $__env->startSection('judul', $program->name); ?>

<?php $__env->startSection('konten'); ?>
  <section class="py-12">
    <div class="mx-auto w-[min(860px,100%-2.5rem)]">
      <a href="<?php echo e(route('programs.index')); ?>" class="text-sm font-semibold text-emerald-700 hover:underline">&larr; Kembali ke daftar program</a>

      <article class="mt-4 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <?php if($program->image): ?>
          <img
            src="<?php echo e(asset('storage/' . $program->image)); ?>"
            alt="<?php echo e($program->nama); ?>"
            class="program-hero-img border-b border-slate-200"
          >
        <?php else: ?>
          <div class="flex h-56 items-center justify-center border-b border-slate-200 bg-slate-100 text-slate-500">
            Program ini belum memiliki gambar.
          </div>
        <?php endif; ?>

        <div class="p-6">
          <h1 class="text-2xl font-bold text-slate-900"><?php echo e($program->name); ?></h1>
          <p class="mt-3 text-slate-700"><?php echo e($program->description ?: 'Tidak ada deskripsi.'); ?></p>

          <?php if($program->image): ?>
            <dl class="mt-5 grid gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm sm:grid-cols-2">
              <div>
                <dt class="text-slate-500">Path di database</dt>
                <dd class="mt-1 font-mono font-semibold text-slate-800"><?php echo e($program->image); ?></dd>
              </div>
              <div>
                <dt class="text-slate-500">URL publik</dt>
                <dd class="mt-1 truncate font-mono text-emerald-700">
                  <a href="<?php echo e(asset('storage/' . $program->image)); ?>" target="_blank" rel="noopener" class="underline"><?php echo e(asset('storage/' . $program->image)); ?></a>
                </dd>
              </div>
            </dl>
          <?php endif; ?>

          <div class="mt-6 flex flex-wrap gap-2">
            <a href="<?php echo e(route('programs.edit', $program)); ?>" class="rounded-lg bg-blue-600 px-4 py-2 font-semibold text-white hover:bg-blue-700">Edit Program</a>
            <form action="<?php echo e(route('programs.destroy', $program)); ?>" method="POST" onsubmit="return confirm(<?php echo \Illuminate\Support\Js::from('Hapus program ' . $program->name . '?')->toHtml() ?>)">
              <?php echo csrf_field(); ?>
              <?php echo method_field('DELETE'); ?>
              <button type="submit" class="rounded-lg bg-red-600 px-4 py-2 font-semibold text-white hover:bg-red-700">Hapus Program</button>
            </form>
          </div>
        </div>
      </article>
    </div>
  </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\USER\Downloads\toko-madura-web\manajement-toko-madura\week12\resources\views/programs/show.blade.php ENDPATH**/ ?>