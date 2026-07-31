<?php $__env->startSection('title','Kelola Tinta Sablon'); ?>

<?php $__env->startSection('content'); ?>
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Kelola Tinta Sablon</h3>
        <a href="<?php echo e(url('/tintas/create')); ?>" class="btn btn-primary">Tambah Tinta Baru</a>
    </div>

    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle"></i> <?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-circle"></i> <?php echo e(session('error')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Tinta</th>
                            <th>Warna</th>
                            <th>Stok (ml)</th>
                            <th>Min. Stok (ml)</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $tintas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tinta): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="<?php echo e($tinta->isLowStock() ? 'table-warning' : ''); ?>">
                            <td><?php echo e($tinta->id); ?></td>
                            <td><?php echo e($tinta->nama_tinta); ?></td>
                            <td><?php echo e($tinta->warna); ?></td>
                            <td><?php echo e(number_format($tinta->stok_ml)); ?></td>
                            <td><?php echo e(number_format($tinta->min_stok)); ?></td>
                            <td>
                                <?php if($tinta->isLowStock()): ?>
                                    <span class="badge bg-danger">Stok Menipis</span>
                                <?php else: ?>
                                    <span class="badge bg-success">Stok Aman</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="<?php echo e(url('/tintas/' . $tinta->id . '/edit')); ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
                                <button type="button" class="btn btn-sm btn-info" data-bs-toggle="modal" data-bs-target="#restockModal<?php echo e($tinta->id); ?>">Restock</button>
                                <a href="<?php echo e(url('/tintas/' . $tinta->id . '/history')); ?>" class="btn btn-sm btn-outline-info">Riwayat</a>
                                <form action="<?php echo e(url('/tintas/' . $tinta->id)); ?>" method="post" class="d-inline-block" onsubmit="return confirm('Yakin ingin menghapus tinta ini?');">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>

                        <!-- Restock Modal -->
                        <div class="modal fade" id="restockModal<?php echo e($tinta->id); ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="<?php echo e(url('/tintas/' . $tinta->id . '/restock')); ?>" method="post">
                                        <?php echo csrf_field(); ?>
                                        <div class="modal-header">
                                            <h5 class="modal-title">Restock Tinta: <?php echo e($tinta->nama_tinta); ?></h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p>Stok saat ini: <strong><?php echo e(number_format($tinta->stok_ml)); ?> ml</strong></p>
                                            <div class="mb-3">
                                                <label class="form-label">Jumlah Tambahan (ml)</label>
                                                <input type="number" name="jumlah_ml" class="form-control" required min="1">
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-primary">Tambah Stok</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="7" class="text-center">Tidak ada data tinta</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="mt-3"><?php echo e($tintas->links()); ?></div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp_baru\htdocs\hypo-studio-web-app-main (2)\hypo-studio-web-app-main\hypo-studio-web-app-main\resources\views/tintas/index.blade.php ENDPATH**/ ?>