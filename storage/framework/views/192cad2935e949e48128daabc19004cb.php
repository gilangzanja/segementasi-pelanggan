<?php $__env->startSection('title','Owner Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<div class="container">
    <h3>Owner Dashboard</h3>
    <p class="text-muted">Halaman ini hanya dapat diakses oleh Owner.</p>

    <div class="card mb-3">
        <div class="card-body">
            <h5>Daftar Owner</h5>
            <ul>
                <?php $__currentLoopData = $owners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($o->user->name ?? 'User tidak ditemukan'); ?> (ID: <?php echo e($o->id); ?>)</li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <p>Gunakan link <a href="<?php echo e(url('/owner/report')); ?>">Laporan Owner</a> untuk melihat laporan detail.</p>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp_baru\htdocs\hypo-studio-web-app-main (2)\hypo-studio-web-app-main\hypo-studio-web-app-main\resources\views/owner/dashboard.blade.php ENDPATH**/ ?>