<?php ob_start(); ?>

<div class="card shadow border-0 border-start border-5 border-danger mb-4">
    <div class="card-body">
        <h2 class="mb-1 text-danger"><i class="bi bi-shield-exclamation me-2"></i><?= e($errorTitle ?? 'Access Denied') ?></h2>
        <p class="text-muted mb-0">Role-Based Access Control (RBAC)</p>
    </div>
</div>

<div class="alert alert-danger shadow-sm" role="alert">
    <h5 class="alert-heading"><i class="bi bi-lock-fill me-2"></i>Permission Required</h5>
    <p class="mb-2"><?= e($errorMessage ?? 'You do not have permission to access this resource.') ?></p>
    <p class="mb-0 small">Signed in as: <strong><?= e(currentUser()['fld_staff_name'] ?? '') ?></strong> (Role: <strong><?= e(currentUser()['fld_staff_role'] ?? '') ?></strong>)</p>
</div>

<div class="d-flex gap-2">
    <a href="<?= BASE_URL ?>" class="btn btn-primary">
        <i class="bi bi-house-fill me-1"></i>Return to Home
    </a>
    <a href="<?= BASE_URL ?>productcontroller" class="btn btn-outline-secondary">
        <i class="bi bi-tablet me-1"></i>View Products
    </a>
    <a href="<?= BASE_URL ?>ordercontroller" class="btn btn-outline-secondary">
        <i class="bi bi-cart-fill me-1"></i>Manage Orders
    </a>
</div>

<?php
$content = ob_get_clean();
require_once 'layout.php';
?>
