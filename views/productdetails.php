<?php ob_start(); ?>

<div class="card shadow border-0 border-start border-5 border-primary mb-4">
    <div class="card-body">
        <div class="row align-items-center">
            <div class="col">
                <h2 class="mb-1">Product Details</h2>
                <p class="text-muted mb-0"><?= e($aproduct['fld_product_num']) ?> — <?= e($aproduct['fld_product_name']) ?></p>
            </div>
            <div class="col-auto">
                <a href="<?= BASE_URL ?>productcontroller" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Back to Products
                </a>
                <?php if (isAdmin()): ?>
                <a href="<?= BASE_URL ?>productcontroller/edit/<?= rawurlencode((string) $aproduct['fld_product_num']) ?>" class="btn btn-warning ms-1">
                    <i class="bi bi-pencil me-1"></i>Edit Product
                </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body p-4">
        <div class="row g-4 align-items-center">
            <div class="col-md-5 text-center">
                <?php if (!empty($aproduct['fld_product_image'])): ?>
                    <img src="<?= BASE_URL ?>images/<?= rawurlencode((string) $aproduct['fld_product_image']) ?>"
                         alt="<?= e($aproduct['fld_product_name']) ?>"
                         class="img-fluid rounded border bg-white p-2 shadow-sm"
                         style="max-height: 360px; object-fit: contain;">
                    <div class="text-muted small mt-2">Image file: <?= e($aproduct['fld_product_image']) ?></div>
                <?php else: ?>
                    <div class="bg-light rounded border p-5 text-muted">
                        <i class="bi bi-image fs-1 d-block mb-2"></i>
                        No image available for this product.
                    </div>
                <?php endif; ?>
            </div>
            <div class="col-md-7">
                <table class="table table-bordered mb-0">
                    <tbody>
                        <tr>
                            <th class="table-light" style="width: 35%;">Product ID</th>
                            <td><?= e($aproduct['fld_product_num']) ?></td>
                        </tr>
                        <tr>
                            <th class="table-light">Name</th>
                            <td class="fw-semibold"><?= e($aproduct['fld_product_name']) ?></td>
                        </tr>
                        <tr>
                            <th class="table-light">Price</th>
                            <td class="fw-bold text-primary"><?= money($aproduct['fld_product_price']) ?></td>
                        </tr>
                        <tr>
                            <th class="table-light">Brand</th>
                            <td><?= e($aproduct['fld_product_brand']) ?></td>
                        </tr>
                        <tr>
                            <th class="table-light">Screen Type</th>
                            <td><?= e($aproduct['fld_product_screen_type']) ?></td>
                        </tr>
                        <tr>
                            <th class="table-light">Storage Capacity</th>
                            <td><?= e($aproduct['fld_product_storage']) ?></td>
                        </tr>
                        <tr>
                            <th class="table-light">Stock Quantity</th>
                            <td><?= e($aproduct['fld_product_quantity']) ?> units</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once 'layout.php';
?>
