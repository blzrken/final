<?php ob_start(); ?>

<div class="card shadow border-0 border-start border-5 border-primary mb-4">
    <div class="card-body">
        <h2 class="mb-1">Products</h2>
        <p class="text-muted mb-0">Manage and track all your products</p>
    </div>
</div>

<?php if (!empty($flash) && ($flash['context'] ?? '') === 'danger'): ?>
<div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
    <i class="bi bi-exclamation-triangle-fill me-2"></i><?= e($flash['message'] ?? '') ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<?php endif; ?>

<?php if (!isAdmin()): ?>
<div class="alert alert-info shadow-sm" role="alert">
    <i class="bi bi-info-circle-fill me-2"></i><strong>Read-Only Access (Normal Staff):</strong> You can view product listings and details. Creating, editing, or deleting products requires an Admin account.
</div>
<?php endif; ?>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <!-- Form Header -->
        <div class="row g-0 align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0">
                    <i class="bi bi-pencil-square text-primary me-2"></i>
                    <?= isset($aproduct) ? 'Edit Product' : 'Product Form' ?>
                </h5>
                <small class="text-muted">Fill in the details of a product</small>
            </div>
            <div class="col-auto">
                <span class="badge bg-primary">* Required fields</span>
            </div>
        </div>

        <hr>

        <form action="<?= BASE_URL ?>productcontroller/<?= isset($aproduct) ? 'update' : 'save' ?>" method="post" enctype="multipart/form-data" class="needs-validation" novalidate>
            <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
            <?php if (isset($aproduct)): ?>
                <input type="hidden" name="original_product_num" value="<?= e($aproduct['fld_product_num']) ?>">
            <?php endif; ?>
            <div class="row g-3">
                <div class="col-md-3">
                    <label for="pid" class="form-label">Product ID <span class="text-danger" aria-hidden="true">*</span></label>
                    <input name="product_num" maxlength="255" pattern="[A-Za-z0-9_\-]+" id="pid" type="text" class="form-control" placeholder="Enter Product ID" value="<?= e($aproduct['fld_product_num'] ?? '') ?>" required>
                    <div class="invalid-feedback">Please enter the product ID.</div>
                </div>
                <div class="col-md-3">
                    <label for="name" class="form-label">Name <span class="text-danger" aria-hidden="true">*</span></label>
                    <input name="product_name" id="name" type="text" class="form-control" placeholder="Enter Product Name" value="<?= e($aproduct['fld_product_name'] ?? '') ?>" required>
                    <div class="invalid-feedback">Please enter the product name.</div>
                </div>
                <div class="col-md-3">
                    <label for="price" class="form-label">Price <span class="text-danger" aria-hidden="true">*</span></label>
                    <input name="product_price" id="price" type="number" class="form-control" placeholder="Enter Price" value="<?= e($aproduct['fld_product_price'] ?? '') ?>" required min="0" step="0.01">
                    <div class="invalid-feedback">Please enter a valid price (0 or more).</div>
                </div>
                <div class="col-md-3">
                    <label for="brand" class="form-label">Brand <span class="text-danger" aria-hidden="true">*</span></label>
                    <select name="product_brand" id="brand" class="form-select" required>
                        <option value="">Select Brand</option>
                        <option value="Amazon Kindle" <?= ($aproduct['fld_product_brand'] ?? '') === 'Amazon Kindle' ? 'selected' : '' ?>>Amazon Kindle</option>
                        <option value="Kobo" <?= ($aproduct['fld_product_brand'] ?? '') === 'Kobo' ? 'selected' : '' ?>>Kobo</option>
                        <option value="reMarkable" <?= ($aproduct['fld_product_brand'] ?? '') === 'reMarkable' ? 'selected' : '' ?>>reMarkable</option>
                        <option value="Sony Reader" <?= ($aproduct['fld_product_brand'] ?? '') === 'Sony Reader' ? 'selected' : '' ?>>Sony Reader</option>
                        <option value="Barnes &amp; Noble" <?= ($aproduct['fld_product_brand'] ?? '') === 'Barnes & Noble' ? 'selected' : '' ?>>Barnes &amp; Noble</option>
                        <option value="PocketBook" <?= ($aproduct['fld_product_brand'] ?? '') === 'PocketBook' ? 'selected' : '' ?>>PocketBook</option>
                    </select>
                    <div class="invalid-feedback">Please select a brand.</div>
                </div>
                <div class="col-md-3">
                    <label for="product_screen" class="form-label">Screen Type <span class="text-danger" aria-hidden="true">*</span></label>
                    <select name="product_screen" id="product_screen" class="form-select" required>
                        <option value="">Select Screen Type</option>
                        <option value="E-Ink Carta" <?= ($aproduct['fld_product_screen_type'] ?? '') === 'E-Ink Carta' ? 'selected' : '' ?>>E-Ink Carta</option>
                        <option value="E-Ink Kaleido" <?= ($aproduct['fld_product_screen_type'] ?? '') === 'E-Ink Kaleido' ? 'selected' : '' ?>>E-Ink Kaleido</option>
                        <option value="Canvas Paper Display" <?= ($aproduct['fld_product_screen_type'] ?? '') === 'Canvas Paper Display' ? 'selected' : '' ?>>Canvas Paper Display</option>
                    </select>
                    <div class="invalid-feedback">Please select a screen type.</div>
                </div>
                <div class="col-md-3">
                    <label for="product_storage" class="form-label">Storage Capacity <span class="text-danger" aria-hidden="true">*</span></label>
                    <select name="product_storage" id="product_storage" class="form-select" required>
                        <option value="">Select Storage</option>
                        <option value="8 GB" <?= ($aproduct['fld_product_storage'] ?? '') === '8 GB' ? 'selected' : '' ?>>8 GB</option>
                        <option value="16 GB" <?= ($aproduct['fld_product_storage'] ?? '') === '16 GB' ? 'selected' : '' ?>>16 GB</option>
                        <option value="32 GB" <?= ($aproduct['fld_product_storage'] ?? '') === '32 GB' ? 'selected' : '' ?>>32 GB</option>
                        <option value="64 GB" <?= ($aproduct['fld_product_storage'] ?? '') === '64 GB' ? 'selected' : '' ?>>64 GB</option>
                    </select>
                    <div class="invalid-feedback">Please select a storage capacity.</div>
                </div>
                <div class="col-md-3">
                    <label for="quantity" class="form-label">Quantity <span class="text-danger" aria-hidden="true">*</span></label>
                    <input name="product_quantity" id="quantity" type="number" class="form-control" placeholder="Enter Quantity" value="<?= e($aproduct['fld_product_quantity'] ?? '') ?>" required min="0">
                    <div class="invalid-feedback">Please enter a quantity (0 or more).</div>
                </div>
                <div class="col-md-3">
                    <label for="product_image" class="form-label">Product Image</label>
                    <input name="product_image" id="product_image" type="file" class="form-control" accept="image/jpeg,image/png,image/webp,image/gif">
                    <?php if (!empty($aproduct['fld_product_image'])): ?>
                        <div class="form-text">
                            Current: <a href="<?= BASE_URL ?>images/<?= rawurlencode((string) $aproduct['fld_product_image']) ?>" target="_blank"><?= e($aproduct['fld_product_image']) ?></a>
                            (leave blank to keep existing)
                        </div>
                    <?php else: ?>
                        <div class="form-text">JPG, PNG, WEBP, or GIF</div>
                    <?php endif; ?>
                </div>
            </div>

            <hr class="mt-4 mb-3">

            <div>
                <button type="submit" name="create" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i><?= isset($aproduct) ? 'Update' : 'Create' ?>
                </button>
                <button type="reset" class="btn btn-secondary">
                    <i class="bi bi-arrow-counterclockwise me-1"></i>Clear
                </button>
                <?php if (isset($aproduct)): ?>
                    <a href="<?= BASE_URL ?>productcontroller" class="btn btn-outline-secondary">Cancel</a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="row align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0">
                    <i class="bi bi-table text-primary me-2"></i> Product List
                </h5>
                <small class="text-muted">View and manage all products in the inventory</small>
            </div>
            <div class="col-auto">
                <span class="badge bg-success">Total: <?= count($products) ?> items</span>
            </div>
        </div>

        <hr>

        <div class="table-responsive">
            <table id="productsTable" class="table table-striped table-hover align-middle datatable">
                <thead class="table-dark">
                    <tr>
                        <th>Product ID</th>
                        <th class="no-export no-sort">Image</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Brand</th>
                        <th class="no-export no-sort">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                    <tr>
                        <td><?= e($product['fld_product_num'] ?? '') ?></td>
                        <td>
                            <?php if (!empty($product['fld_product_image'])): ?>
                                <img src="<?= BASE_URL ?>images/<?= rawurlencode((string) $product['fld_product_image']) ?>" alt="<?= e($product['fld_product_name'] ?? 'Product') ?>" class="rounded border bg-white" style="width: 48px; height: 48px; object-fit: cover;">
                            <?php else: ?>
                                <span class="badge bg-secondary">No Image</span>
                            <?php endif; ?>
                        </td>
                        <td><?= e($product['fld_product_name'] ?? '') ?></td>
                        <td><?= money($product['fld_product_price']) ?></td>
                        <td><?= e($product['fld_product_brand'] ?? '') ?></td>
                        <td>
                            <a href="<?= BASE_URL ?>productcontroller/details/<?= rawurlencode((string) $product['fld_product_num']) ?>" class="btn btn-sm btn-secondary" title="Product Details" aria-label="Product Details">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="#" class="btn btn-sm btn-info text-white"
                               data-bs-toggle="modal"
                               data-bs-target="#imageModal"
                               data-image="<?= e($product['fld_product_image'] ?? '') ?>"
                               data-product="<?= e($product['fld_product_num'] ?? '') ?> - <?= e($product['fld_product_name'] ?? '') ?>"
                               title="Preview image"
                               aria-label="Preview product image">
                                <i class="bi bi-image"></i>
                            </a>
                            <a href="<?= BASE_URL ?>productcontroller/edit/<?= rawurlencode((string) $product['fld_product_num']) ?>" class="btn btn-sm btn-warning" title="Edit product" aria-label="Edit product">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="<?= BASE_URL ?>productcontroller/delete/<?= rawurlencode((string) $product['fld_product_num']) ?>" method="post" class="d-inline" onsubmit="return confirm('Delete this product?');">
                                <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">
                                <button type="submit" class="btn btn-sm btn-danger" title="Delete product" aria-label="Delete product"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Product Image Modal -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="imageModalLabel">Product Image</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <img id="modalImage" src="" alt="Product image" class="img-fluid rounded" style="max-height: 70vh;">
                <p id="modalNoImage" class="text-muted d-none mt-3">No image available for this product.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const imageModal = document.getElementById('imageModal');
    if (!imageModal) return;

    imageModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const imageFile = button.getAttribute('data-image');
        const productLabel = button.getAttribute('data-product');

        const modalImage = document.getElementById('modalImage');
        const modalNoImage = document.getElementById('modalNoImage');
        const modalTitle = document.getElementById('imageModalLabel');

        modalTitle.textContent = productLabel || 'Product Image';

        if (imageFile && imageFile.trim() !== '') {
            modalImage.src = '<?= BASE_URL ?>images/' + encodeURIComponent(imageFile.trim());
            modalImage.classList.remove('d-none');
            modalNoImage.classList.add('d-none');
        } else {
            modalImage.src = '';
            modalImage.classList.add('d-none');
            modalNoImage.classList.remove('d-none');
        }
    });
});
</script>

<?php require __DIR__ . '/toast.php'; ?>

<?php
$content = ob_get_clean();
require_once 'layout.php';
?>
