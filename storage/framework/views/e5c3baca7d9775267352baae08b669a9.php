<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', config('hypo.app_name')); ?></title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <link href="<?php echo e(asset('css/app.css')); ?>" rel="stylesheet">
    <?php echo $__env->yieldContent('css'); ?>
</head>

<body>
    <div class="wrapper">

        <!-- SIDEBAR -->
        <nav class="sidebar">
            <div class="sidebar-header">
                <h3 class="text-white">
                    <i class="fas fa-chart-line"></i> <?php echo e(config('hypo.app_name')); ?>

                </h3>
            </div>

            <?php
                $role = Auth::user()->role ?? null;
            ?>

            <ul class="nav flex-column">

                
                <?php if($role === 'admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>"
                            href="<?php echo e(url('/dashboard')); ?>">
                            <i class="fas fa-home"></i> Dashboard
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('customers*') ? 'active' : ''); ?>"
                            href="<?php echo e(route('customers.index')); ?>">
                            <i class="fas fa-users"></i> Data Pelanggan
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('orders*') ? 'active' : ''); ?>"
                            href="<?php echo e(route('orders.index')); ?>">
                            <i class="fas fa-shopping-cart"></i> Data Pemesanan
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->routeIs('clustering*') ? 'active' : ''); ?>"
                            href="<?php echo e(url('/clustering')); ?>">
                            <i class="fas fa-network-wired"></i> Analisis K-Means
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->is('users*') ? 'active' : ''); ?>"
                            href="<?php echo e(url('/users')); ?>">
                            <i class="fas fa-user-cog"></i> Kelola User
                        </a>
                    </li>
                <?php endif; ?>


                
                <?php if($role === 'gudang'): ?>
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->is('gudang*') && !request()->is('tintas*') ? 'active' : ''); ?>"
                            href="<?php echo e(url('/gudang')); ?>">
                            <i class="fas fa-warehouse"></i> Stok Kaos
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->is('tintas*') ? 'active' : ''); ?>"
                            href="<?php echo e(url('/tintas')); ?>">
                            <i class="fas fa-fill-drip"></i> Tinta Sablon
                        </a>
                    </li>
                <?php endif; ?>


                
                <?php if($role === 'owner'): ?>
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->is('owner/dashboard*') ? 'active' : ''); ?>"
                            href="<?php echo e(url('/owner/dashboard')); ?>">
                            <i class="fas fa-chart-line"></i> Dashboard Owner
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->is('owner/report*') ? 'active' : ''); ?>"
                            href="<?php echo e(url('/owner/report')); ?>">
                            <i class="fas fa-file-alt"></i> Laporan Owner
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->is('owner/clustering*') ? 'active' : ''); ?>"
                            href="<?php echo e(url('/owner/clustering')); ?>">
                            <i class="fas fa-network-wired"></i> Analisis K-Means
                        </a>
                    </li>
                <?php endif; ?>


                <!-- LOGOUT -->
                <li class="nav-divider"></li>

                <li class="nav-item">
                    <form action="<?php echo e(url('/logout')); ?>" method="POST" class="d-inline">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="nav-link btn btn-link text-start w-100">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </li>

            </ul>
        </nav>



        <!-- MAIN CONTENT -->
        <div class="main-content">

            <!-- NAVBAR -->
            <nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom">
                <div class="container-fluid">
                    <span class="navbar-brand">
                        <i class="fas fa-bars toggle-sidebar"></i>
                    </span>

                    <div class="ms-auto d-flex align-items-center">
                        <span class="me-3 text-muted">
                            <i class="fas fa-user-circle"></i> <?php echo e(Auth::user()->name ?? ''); ?>

                        </span>
                    </div>
                </div>
            </nav>
            <!-- NAVBAR END -->


            <div class="page-content">

                <!-- ALERTS -->
                <?php if($errors->any()): ?>
                    <div class="alert alert-danger alert-dismissible fade show">
                        <strong>Error:</strong>
                        <ul class="mb-0">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $err): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($err); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if(session('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="fas fa-check-circle"></i> <?php echo e(session('success')); ?>

                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php echo $__env->yieldContent('content'); ?>

            </div>


            <!-- FOOTER -->
            <footer class="bg-light text-center py-3 mt-5 border-top">
                <p class="text-muted mb-0">
                    &copy; 2025 <?php echo e(config('hypo.app_name')); ?>. All rights reserved.
                </p>
            </footer>

        </div>

    </div>


    <!-- JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script src="<?php echo e(asset('js/app.js')); ?>"></script>
    <?php echo $__env->yieldContent('js'); ?>
</body>
</html>
<?php /**PATH C:\xampp_baru\htdocs\hypo-studio-web-app-main (2)\hypo-studio-web-app-main\hypo-studio-web-app-main\resources\views/layouts/app.blade.php ENDPATH**/ ?>