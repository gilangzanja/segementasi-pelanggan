<?php $__env->startSection('title', 'Detail Hasil Clustering - Owner'); ?>

<?php $__env->startSection('css'); ?>
<style>
    .chart-section {
        transition: opacity 0.3s ease-in-out;
    }
    .chart-section.hidden {
        display: none;
        opacity: 0;
    }
    .chart-section.visible {
        display: block;
        opacity: 1;
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-6">
            <h1 class="h3 mb-0">
                <i class="fas fa-chart-pie"></i> Detail Hasil Clustering
            </h1>
        </div>
        <div class="col-md-6 text-end">
            <a href="<?php echo e(url('/owner/clustering')); ?>" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-12">
            <div class="alert alert-info">
                <strong>Analisis:</strong> <?php echo e($cluster->name); ?> |
                <strong>Tanggal:</strong> <?php echo e(optional($cluster->analysis_date)->format('d M Y H:i') ?? 'N/A'); ?> |
                <strong>K Value:</strong> <?php echo e($cluster->k_value); ?>

            </div>
        </div>
    </div>

    <!-- Statistics (per cluster) -->
    <div class="row mb-4">
        <?php
            $params = is_string($cluster->params) ? json_decode($cluster->params, true) : ($cluster->params ?? []);
            $defaultFeatures = ['recency','frequency','spending'];
        ?>
        <?php for($i = 1; $i <= $cluster->k_value; $i++): ?>
            <?php
                $label = $statistics[$i]['label'] ?? null;
                $count = $statistics[$i]['count'] ?? 0;
                $features = $params['features'] ?? $defaultFeatures;
                $statsForI = $statistics[$i] ?? [];
            ?>
            <div class="col-md-4 mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title">
                            Kelompok <?php echo e($i); ?>

                            <?php if($label): ?>
                                <span class="badge bg-info"><?php echo e($label); ?></span>
                            <?php endif; ?>
                        </h5>
                        <hr>
                        <p class="mb-2"><strong>Jumlah Pelanggan:</strong><br>
                            <span class="badge bg-primary" style="font-size: 14px;"><?php echo e($count); ?></span>
                        </p>
                        <?php $__currentLoopData = $features; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $key = "avg_{$f}";
                                $val = $statsForI[$key] ?? ($statsForI['averages'][$f] ?? null);
                            ?>
                            <p class="mb-2"><strong>Rata-rata <?php echo e(ucfirst($f)); ?>:</strong><br>
                                <?php if(is_null($val)): ?>
                                    -
                                <?php else: ?>
                                    <?php if(in_array($f, ['spending']) || Str::contains($f, 'spend')): ?>
                                        Rp <?php echo e(number_format($val, 0, ',', '.')); ?>

                                    <?php elseif($f === 'recency'): ?>
                                        <?php echo e(number_format($val, 2)); ?> hari
                                    <?php elseif($f === 'frequency'): ?>
                                        <?php echo e(number_format($val, 2)); ?> transaksi
                                    <?php else: ?>
                                        <?php echo e(is_numeric($val) ? number_format($val, 2) : $val); ?>

                                    <?php endif; ?>
                                <?php endif; ?>
                            </p>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>
        <?php endfor; ?>
    </div>

    <!-- Product Type Distribution per Cluster -->
    <?php if(!empty($productTypes)): ?>
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">
                        <i class="fas fa-box"></i> Distribusi Produk per Kelompok
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <?php for($i = 1; $i <= $cluster->k_value; $i++): ?>
                            <div class="col-md-4 mb-3">
                                <h6>Kelompok <?php echo e($i); ?></h6>
                                <?php if(!empty($productTypes[$i])): ?>
                                    <ul class="list-unstyled">
                                        <?php $__currentLoopData = $productTypes[$i]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type => $percentage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <li class="mb-2">
                                                <strong><?php echo e($type); ?>:</strong>
                                                <div class="progress" style="height: 20px;">
                                                    <div class="progress-bar" role="progressbar" style="width: <?php echo e($percentage); ?>%;">
                                                        <?php echo e(number_format($percentage, 1)); ?>%
                                                    </div>
                                                </div>
                                            </li>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </ul>
                                <?php else: ?>
                                    <p class="text-muted small">Tidak ada data produk</p>
                                <?php endif; ?>
                            </div>
                        <?php endfor; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Cluster Members Table -->
    <div class="row">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">
                        <i class="fas fa-table"></i> Daftar Pelanggan per Kelompok
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th width="5%">No</th>
                                    <th>Nama Pelanggan</th>
                                    <th width="10%">Cluster</th>
                                    <th width="12%">Frekuensi</th>
                                    <th width="15%">Total Spending</th>
                                    <th width="12%">Last Order</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $membersMetrics; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $metric): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td><?php echo e($key + 1); ?></td>
                                        <td>
                                            <strong><?php echo e($metric['name'] ?? '-'); ?></strong>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary">Kelompok <?php echo e($metric['cluster'] ?? '-'); ?></span>
                                            <?php if(!empty($statistics[$metric['cluster']]['label'])): ?>
                                                <br><small class="text-muted"><?php echo e($statistics[$metric['cluster']]['label']); ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php echo e($metric['frequency'] ?? 0); ?> transaksi
                                        </td>
                                        <td>
                                            Rp <?php echo e(number_format($metric['total_spent'] ?? 0, 0, ',', '.')); ?>

                                        </td>
                                        <td>
                                            <?php echo e($metric['last_order'] ? \Carbon\Carbon::parse($metric['last_order'])->format('d M Y') : '-'); ?>

                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-3">
                                            Tidak ada data pelanggan
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp_baru\htdocs\hypo-studio-web-app-main (2)\hypo-studio-web-app-main\hypo-studio-web-app-main\resources\views/owner/clustering-results.blade.php ENDPATH**/ ?>