<?php $__env->startSection('title','Riwayat Pemakaian Tinta'); ?>

<?php $__env->startSection('content'); ?>
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Riwayat Pemakaian: <?php echo e($tinta->nama_tinta); ?> (<?php echo e($tinta->warna); ?>)</h3>
        <a href="<?php echo e(url('/tintas')); ?>" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="card mb-3">
        <div class="card-body">
            <div class="row">
                <div class="col-md-3">
                    <strong>Stok Saat Ini:</strong><br>
                    <span class="h4"><?php echo e(number_format($tinta->stok_ml)); ?> ml</span>
                </div>
                <div class="col-md-3">
                    <strong>Min. Stok:</strong><br>
                    <span class="h4"><?php echo e(number_format($tinta->min_stok)); ?> ml</span>
                </div>
                <div class="col-md-3">
                    <strong>Harga/ml:</strong><br>
                    <span class="h4">Rp <?php echo e(number_format($tinta->harga_per_ml, 2)); ?></span>
                </div>
                <div class="col-md-3">
                    <strong>Status:</strong><br>
                    <?php if($tinta->isLowStock()): ?>
                        <span class="badge bg-danger fs-6">Stok Menipis</span>
                    <?php else: ?>
                        <span class="badge bg-success fs-6">Stok Aman</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h5>Riwayat Pemakaian</h5>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Order ID</th>
                            <th>Pelanggan</th>
                            <th>ML Dipakai</th>
                            <th>Harga/ml</th>
                            <th>Total Harga</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $usages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $usage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><?php echo e($usage->created_at->format('d/m/Y H:i')); ?></td>
                            <td>#<?php echo e($usage->order_id); ?></td>
                            <td><?php echo e($usage->order->customer->name ?? '-'); ?></td>
                            <td><?php echo e(number_format($usage->ml_used)); ?> ml</td>
                            <td>Rp <?php echo e(number_format($usage->harga_per_ml, 2)); ?></td>
                            <td>Rp <?php echo e(number_format($usage->total_harga, 2)); ?></td>
                            <td><?php echo e($usage->keterangan ?? '-'); ?></td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="7" class="text-center">Belum ada riwayat pemakaian</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="mt-3"><?php echo e($usages->links()); ?></div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp_baru\htdocs\hypo-studio-web-app-main (2)\hypo-studio-web-app-main\hypo-studio-web-app-main\resources\views/tintas/history.blade.php ENDPATH**/ ?>