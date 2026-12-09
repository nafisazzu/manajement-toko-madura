<?php $__env->startSection('judul', 'Edit ' . $program->name); ?>

<?php $__env->startSection('konten'); ?>
  <section class="py-12">
    <div class="mx-auto w-[min(720px,100%-2.5rem)]">
      <a href="<?php echo e(route('programs.show', $program)); ?>" class="text-sm font-semibold text-emerald-700 hover:underline">&larr; Kembali ke detail program</a>
      <h1 class="mt-3 text-2xl font-bold">Edit Program</h1>
      <p class="mt-1 text-slate-600">Perbarui data atau unggah gambar baru melalui <code>multipart/form-data</code>.</p>

      <form action="<?php echo e(route('programs.update', $program)); ?>" method="POST" enctype="multipart/form-data" novalidate class="mt-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>
        <?php echo $__env->make('programs._form', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <div class="mt-6 flex gap-2">
          <button type="submit" class="rounded-lg bg-blue-600 px-5 py-2.5 font-semibold text-white hover:bg-blue-700">Update Program</button>
          <a href="<?php echo e(route('programs.show', $program)); ?>" class="rounded-lg bg-slate-100 px-5 py-2.5 font-semibold text-slate-700 hover:bg-slate-200">Batal</a>
        </div>
      </form>
    </div>
  </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\USER\Downloads\toko-madura-web\manajement-toko-madura\week12\resources\views/programs/edit.blade.php ENDPATH**/ ?>