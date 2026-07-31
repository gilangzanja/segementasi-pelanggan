<?php $__env->startSection('title', 'Laporan Owner'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-md-12">
            <h1 class="h3">Laporan Owner</h1>
            <p class="text-muted">Halaman monitoring untuk role Owner (view only).</p>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card p-3">
                <h5>Total Orders</h5>
                <p class="display-6"><?php echo e(number_format($totalOrders)); ?></p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3">
                <h5>Total Revenue</h5>
                <p class="display-6">Rp <?php echo e(number_format($totalRevenue, 0, ',', '.')); ?></p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3">
                <h5>Customers</h5>
                <p class="display-6"><?php echo e(number_format($customerCount)); ?></p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3">
                <h5>Periode</h5>
                <p class="small">30 hari terakhir</p>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-3">
                <div class="card-header">Penjualan 30 Hari Terakhir</div>
                <div class="card-body">
                    <canvas id="salesChart" height="120"></canvas>
                </div>
            </div>

            <div class="card">
                <div class="card-header">Produk Teratas</div>
                <div class="card-body">
                    <ul class="list-group">
                        <?php $__currentLoopData = $topProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <?php echo e($p->product_type); ?>

                                <span class="badge bg-primary"><?php echo e($p->count); ?></span>
                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">Ringkasan</div>
                <div class="card-body">
                    <p>Total Orders: <strong><?php echo e(number_format($totalOrders)); ?></strong></p>
                    <p>Total Revenue: <strong>Rp <?php echo e(number_format($totalRevenue, 0, ',', '.')); ?></strong></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    (function(){
        const data = <?php echo json_encode($ordersLast30->map(fn($r) => ['date' => $r->date, 'count' => (int)$r->count, 'revenue' => (float)$r->revenue])) ?>;
        const labels = data.map(d => d.date);
        const counts = data.map(d => d.count);
        const revenues = data.map(d => d.revenue);

        const ctx = document.getElementById('salesChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Orders',
                    data: counts,
                    backgroundColor: 'rgba(54,162,235,0.6)'
                }, {
                    label: 'Revenue',
                    data: revenues,
                    type: 'line',
                    borderColor: 'rgba(255,99,132,0.8)',
                    backgroundColor: 'rgba(255,99,132,0.2)',
                    yAxisID: 'y_revenue'
                }]
            },
            options: {
                scales: {
                    y: { beginAtZero: true },
                    y_revenue: { position: 'right', beginAtZero: true }
                }
            }
        });
    })();
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp_baru\htdocs\hypo-studio-web-app-main (2)\hypo-studio-web-app-main\hypo-studio-web-app-main\resources\views/owners/report.blade.php ENDPATH**/ ?>