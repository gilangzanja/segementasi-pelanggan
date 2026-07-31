<?php $__env->startSection('title','Tambah Stok Gudang'); ?>

<?php $__env->startSection('content'); ?>
<div class="container">
    <h3>Tambah Stok</h3>
    <form action="<?php echo e(url('/gudang')); ?>" method="post">
        <?php echo csrf_field(); ?>
        <div class="mb-3">
            <label class="form-label">Nama Produk</label>
            <input type="text" name="product_type" class="form-control" required />
        </div>
        <div class="mb-3">
            <label class="form-label">Bahan</label>
            <input type="text" name="bahan" class="form-control" placeholder="Contoh: Cotton Combed 30s, Polyester, dll" />
        </div>
        <div class="mb-3">
            <label class="form-label">Warna</label>
            <input type="text" name="color" class="form-control" />
        </div>
        <div class="mb-3">
            <label class="form-label">Ukuran</label>
            <input type="text" name="size" class="form-control" />
        </div>
        <div class="mb-3">
            <label class="form-label">Kategori</label>
            <input type="text" name="category" class="form-control" />
        </div>
        <div class="mb-3">
            <label class="form-label">Qty</label>
            <input type="number" name="qty" class="form-control" value="0" min="0" />
        </div>
        <button class="btn btn-primary">Simpan</button>
        <a href="<?php echo e(url('/gudang')); ?>" class="btn btn-secondary">Batal</a>
    </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp_baru\htdocs\hypo-studio-web-app-main (2)\hypo-studio-web-app-main\hypo-studio-web-app-main\resources\views/gudang/create.blade.php ENDPATH**/ ?>