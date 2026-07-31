<?php $__env->startSection('title', (isset($order) ? 'Edit' : 'Tambah') . ' Pesanan - Hypo Studio'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-12">
            <a href="<?php echo e(route('orders.index')); ?>" class="btn btn-secondary mb-3">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            <h1 class="h3 mb-0">
                <i class="fas fa-<?php echo e(isset($order) ? 'edit' : 'plus'); ?>"></i>
                <?php echo e(isset($order) ? 'Edit' : 'Tambah'); ?> Pesanan
            </h1>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form action="<?php echo e(isset($order) ? route('orders.update', $order) : route('orders.store')); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <?php if(isset($order)): ?>
                            <?php echo method_field('PUT'); ?>
                        <?php endif; ?>

                        <div class="mb-3">
                            <label for="customer_id" class="form-label">Pelanggan <span class="text-danger">*</span></label>
                            <select class="form-select <?php $__errorArgs = ['customer_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                    id="customer_id" name="customer_id" required>
                                <option value="">Pilih Pelanggan</option>
                                <?php $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($customer->id); ?>" 
                                        <?php echo e(old('customer_id', $order->customer_id ?? '') == $customer->id ? 'selected' : ''); ?>>
                                        <?php echo e($customer->name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <?php $__errorArgs = ['customer_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div class="mb-3">
                            <label for="order_date" class="form-label">Tanggal Pesanan <span class="text-danger">*</span></label>
                            <input type="date" class="form-control <?php $__errorArgs = ['order_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                   id="order_date" name="order_date"
                                   value="<?php echo e(old('order_date', isset($order) ? $order->order_date->format('Y-m-d') : date('Y-m-d'))); ?>" required>
                            <?php $__errorArgs = ['order_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div class="mb-3">
                            <label for="gudang_id" class="form-label">Pilih Produk dari Gudang <span class="text-danger">*</span></label>
                            <select class="form-select <?php $__errorArgs = ['gudang_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                    id="gudang_id" name="gudang_id" required>
                                <option value="">Pilih Produk Gudang</option>
                                <?php $__currentLoopData = $gudangs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $gudang): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($gudang->id); ?>"
                                        data-product="<?php echo e($gudang->product_type); ?>"
                                        data-bahan="<?php echo e($gudang->bahan); ?>"
                                        data-color="<?php echo e($gudang->color); ?>"
                                        data-size="<?php echo e($gudang->size); ?>"
                                        data-category="<?php echo e($gudang->category); ?>"
                                        data-qty="<?php echo e($gudang->qty); ?>"
                                        <?php echo e(old('gudang_id', $order->gudang_id ?? '') == $gudang->id ? 'selected' : ''); ?>>
                                        <?php echo e($gudang->product_type); ?> - <?php echo e($gudang->bahan ?? '-'); ?> - <?php echo e($gudang->color); ?> - <?php echo e($gudang->size); ?> - <?php echo e($gudang->category); ?> (Stok: <?php echo e($gudang->qty); ?>)
                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <?php $__errorArgs = ['gudang_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="quantity" class="form-label">Jumlah <span class="text-danger">*</span></label>
                                <input type="number" class="form-control <?php $__errorArgs = ['quantity'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                       id="quantity" name="quantity" min="1" placeholder="Masukkan jumlah"
                                       value="<?php echo e(old('quantity', $order->quantity ?? '')); ?>" required>
                                <?php $__errorArgs = ['quantity'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="total_price" class="form-label">Total Harga <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" class="form-control <?php $__errorArgs = ['total_price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                           id="total_price" name="total_price" step="0.01" placeholder="Masukkan total harga"
                                           value="<?php echo e(old('total_price', $order->total_price ?? '')); ?>" required>
                                </div>
                                <?php $__errorArgs = ['total_price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>

                        <hr>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5>Tinta Sablon (Opsional)</h5>
                            <button type="button" class="btn btn-sm btn-success" id="btnTambahTinta">
                                <i class="fas fa-plus"></i> Tambah Tinta
                            </button>
                        </div>

                        <div id="tintaContainer">
                            <!-- Tinta Item #1 (Initial) -->
                            <div class="tinta-item border rounded p-3 mb-3" data-index="0">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <strong>Tinta #<span class="tinta-number">1</span></strong>
                                    <button type="button" class="btn btn-sm btn-danger remove-tinta-btn" onclick="hapusTinta(this)" style="display: none;">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Pilih Tinta Sablon</label>
                                        <select class="form-select tinta-select" name="tintas[0][tinta_id]" onchange="updateStokTinta(this)">
                                            <option value="">Tidak Menggunakan Tinta</option>
                                            <?php $__currentLoopData = $tintas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tinta): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($tinta->id); ?>"
                                                    data-stok="<?php echo e($tinta->stok_ml); ?>"
                                                    data-nama="<?php echo e($tinta->nama_tinta); ?>"
                                                    data-warna="<?php echo e($tinta->warna); ?>">
                                                    <?php echo e($tinta->nama_tinta); ?> - <?php echo e($tinta->warna); ?> (Stok: <?php echo e(number_format($tinta->stok_ml)); ?> ml)
                                                </option>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Jumlah Tinta Dipakai (ml)</label>
                                        <input type="number" class="form-control ml-input" name="tintas[0][ml_used]"
                                               min="1" placeholder="Masukkan jumlah ml">
                                        <small class="text-muted">Stok tersedia: <span class="available-tinta-stock">-</span> ml</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="<?php echo e(route('orders.index')); ?>" class="btn btn-outline-secondary">
                                Batal
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $__env->startSection('js'); ?>
<script>
let tintaIndex = 0;
let tintaOptionsHtml = '';

// Global function to update stock display
function updateStokTinta(selectElement) {
    const tintaItem = selectElement.closest('.tinta-item');
    const stockSpan = tintaItem.querySelector('.available-tinta-stock');
    const selectedOption = selectElement.options[selectElement.selectedIndex];

    if (selectedOption.value) {
        stockSpan.textContent = selectedOption.getAttribute('data-stok') || '0';
    } else {
        stockSpan.textContent = '-';
    }
}

// Global function to remove tinta
function hapusTinta(button) {
    button.closest('.tinta-item').remove();
    updateTintaNumbers();
    updateRemoveButtons();
}

// Update remove button visibility
function updateRemoveButtons() {
    const items = document.querySelectorAll('.tinta-item');
    items.forEach((item, index) => {
        const removeBtn = item.querySelector('.remove-tinta-btn');
        if (items.length > 1) {
            removeBtn.style.display = 'inline-block';
        } else {
            removeBtn.style.display = 'none';
        }
    });
}

// Update tinta numbers
function updateTintaNumbers() {
    const items = document.querySelectorAll('.tinta-item');
    items.forEach((item, index) => {
        item.querySelector('.tinta-number').textContent = index + 1;
        item.setAttribute('data-index', index);
        const select = item.querySelector('.tinta-select');
        const input = item.querySelector('.ml-input');
        select.name = `tintas[${index}][tinta_id]`;
        input.name = `tintas[${index}][ml_used]`;
    });
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM Loaded!');

    const gudangSelect = document.getElementById('gudang_id');

    // Handle gudang selection change
    if (gudangSelect) {
        gudangSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            if (selectedOption.value) {
                document.getElementById('display_product_type').value = selectedOption.dataset.product || '';
                document.getElementById('display_bahan').value = selectedOption.dataset.bahan || '-';
                document.getElementById('display_color').value = selectedOption.dataset.color || '';
                document.getElementById('display_size').value = selectedOption.dataset.size || '';
                document.getElementById('display_category').value = selectedOption.dataset.category || '';
                document.getElementById('display_stock').value = selectedOption.dataset.qty || '0';
            } else {
                document.getElementById('display_product_type').value = '';
                document.getElementById('display_bahan').value = '';
                document.getElementById('display_color').value = '';
                document.getElementById('display_size').value = '';
                document.getElementById('display_category').value = '';
                document.getElementById('display_stock').value = '';
            }
        });

        if (gudangSelect.value) {
            gudangSelect.dispatchEvent(new Event('change'));
        }
    }

    // Get tinta options HTML from first select
    const firstTintaSelect = document.querySelector('.tinta-select');
    if (firstTintaSelect) {
        console.log('Found first tinta select, cloning options...');
        tintaOptionsHtml = firstTintaSelect.innerHTML;
        console.log('Tinta options length:', tintaOptionsHtml.length);
    }

    // Handle button tambah tinta with jQuery style for compatibility
    const btnTambahTinta = document.getElementById('btnTambahTinta');
    console.log('Button element:', btnTambahTinta);

    if (btnTambahTinta) {
        console.log('Adding click handler to button...');
        btnTambahTinta.onclick = function(e) {
            e.preventDefault();
            console.log('BUTTON CLICKED! Current index:', tintaIndex);

            tintaIndex++;
            const container = document.getElementById('tintaContainer');

            if (!container) {
                alert('ERROR: Container tidak ditemukan!');
                return;
            }

            console.log('Creating new tinta item #' + (tintaIndex + 1));

            const newItem = document.createElement('div');
            newItem.className = 'tinta-item border rounded p-3 mb-3';
            newItem.setAttribute('data-index', tintaIndex);
            newItem.innerHTML = `
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <strong>Tinta #<span class="tinta-number">${tintaIndex + 1}</span></strong>
                    <button type="button" class="btn btn-sm btn-danger remove-tinta-btn" onclick="hapusTinta(this)">
                        <i class="fas fa-trash"></i> Hapus
                    </button>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Pilih Tinta Sablon</label>
                        <select class="form-select tinta-select" name="tintas[${tintaIndex}][tinta_id]" onchange="updateStokTinta(this)">
                            ${tintaOptionsHtml}
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Jumlah Tinta Dipakai (ml)</label>
                        <input type="number" class="form-control ml-input" name="tintas[${tintaIndex}][ml_used]"
                               min="1" placeholder="Masukkan jumlah ml">
                        <small class="text-muted">Stok tersedia: <span class="available-tinta-stock">-</span> ml</small>
                    </div>
                </div>
            `;

            container.appendChild(newItem);
            console.log('SUCCESS! Total items:', document.querySelectorAll('.tinta-item').length);
            updateRemoveButtons();
        };
    } else {
        console.error('FATAL: Button btnTambahTinta TIDAK DITEMUKAN!');
    }

    updateRemoveButtons();
    console.log('Initialization complete!');
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp_baru\htdocs\hypo-studio-web-app-main (2)\hypo-studio-web-app-main\hypo-studio-web-app-main\resources\views/orders/create.blade.php ENDPATH**/ ?>