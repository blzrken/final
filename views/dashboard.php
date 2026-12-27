<?php ob_start(); ?>

<div class="card shadow border-0 border-start border-5 border-primary mb-4">
    <div class="card-body">
        <div class="row align-items-center">
            <div class="col">
                <h2 class="mb-1">Analytics Dashboard</h2>
                <p class="text-muted mb-0">Live historical database statistics &amp; Google Gemini AI order analysis</p>
            </div>
            <div class="col-auto">
                <a href="<?= BASE_URL ?>dashboardcontroller" class="btn btn-primary btn-sm">
                    <i class="bi bi-arrow-clockwise me-1"></i>Refresh Analysis
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Live Summary KPIs -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body d-flex align-items-center">
                <div class="rounded-3 bg-primary bg-opacity-10 text-primary p-3 me-3 fs-3">
                    <i class="bi bi-currency-dollar"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-0 small text-uppercase">Total Revenue</h6>
                    <h4 class="fw-bold mb-0"><?= money($summary['total_revenue'] ?? 0) ?></h4>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body d-flex align-items-center">
                <div class="rounded-3 bg-warning bg-opacity-10 text-warning p-3 me-3 fs-3">
                    <i class="bi bi-receipt"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-0 small text-uppercase">Total Orders</h6>
                    <h4 class="fw-bold mb-0"><?= (int) ($summary['total_orders'] ?? 0) ?></h4>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body d-flex align-items-center">
                <div class="rounded-3 bg-success bg-opacity-10 text-success p-3 me-3 fs-3">
                    <i class="bi bi-box-seam"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-0 small text-uppercase">Units Sold</h6>
                    <h4 class="fw-bold mb-0"><?= (int) ($summary['total_units_sold'] ?? 0) ?></h4>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body d-flex align-items-center">
                <div class="rounded-3 bg-info bg-opacity-10 text-info p-3 me-3 fs-3">
                    <i class="bi bi-tablet"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-0 small text-uppercase">Catalog Products</h6>
                    <h4 class="fw-bold mb-0"><?= (int) ($summary['total_products'] ?? 0) ?></h4>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if (!empty($aiResult['error'])): ?>
<div class="alert alert-warning shadow-sm mb-4" role="alert">
    <i class="bi bi-exclamation-triangle-fill me-2"></i>
    <strong>Gemini AI Notice:</strong> <?= e($aiResult['error']) ?> (Real database tables and charts remain accurate below.)
</div>
<?php endif; ?>

<div class="row g-4">
    <!-- Analysis 1: Sales Performance Analysis -> Monthly Sales Trend -->
    <div class="col-lg-6">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                <div>
                    <span class="badge bg-primary mb-1">Theme 1: Sales Performance Analysis</span>
                    <h5 class="mb-0"><i class="bi bi-graph-up-arrow text-primary me-2"></i>Monthly Sales Trend</h5>
                </div>
                <span class="badge bg-light text-dark border">Live DB + Gemini</span>
            </div>
            <div class="card-body">
                <div class="mb-3" style="height: 220px;">
                    <canvas id="monthlySalesChart"></canvas>
                </div>

                <div class="table-responsive mb-3">
                    <table class="table table-sm table-striped table-bordered mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>Month</th>
                                <th>Orders</th>
                                <th>Units Sold</th>
                                <th class="text-end">Revenue</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($monthlySales)): ?>
                                <?php foreach ($monthlySales as $row): ?>
                                <tr>
                                    <td><?= e($row['sale_month']) ?></td>
                                    <td><?= (int) $row['order_count'] ?></td>
                                    <td><?= (int) $row['units_sold'] ?></td>
                                    <td class="text-end fw-semibold"><?= money($row['total_revenue']) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="4" class="text-center text-muted">No order history available.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="card bg-light border-0">
                    <div class="card-body">
                        <h6 class="fw-bold text-primary mb-2">
                            <i class="bi bi-stars me-1"></i>Gemini AI Monthly Trend Insights
                        </h6>
                        <?php if (!empty($aiResult['sales_trend_summary'])): ?>
                            <p class="small mb-2"><?= e($aiResult['sales_trend_summary']) ?></p>
                            <?php if (!empty($aiResult['sales_trend_points']) && is_array($aiResult['sales_trend_points'])): ?>
                                <ul class="small mb-0 ps-3">
                                    <?php foreach ($aiResult['sales_trend_points'] as $pt): ?>
                                        <li><?= e($pt) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        <?php else: ?>
                            <p class="small text-muted mb-0">AI narrative unavailable.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Analysis 2: Product Performance Analysis -> Best-Selling Products -->
    <div class="col-lg-6">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                <div>
                    <span class="badge bg-success mb-1">Theme 2: Product Performance Analysis</span>
                    <h5 class="mb-0"><i class="bi bi-trophy-fill text-warning me-2"></i>Best-Selling Products</h5>
                </div>
                <span class="badge bg-light text-dark border">Live DB + Gemini</span>
            </div>
            <div class="card-body">
                <div class="mb-3" style="height: 220px;">
                    <canvas id="bestSellingChart"></canvas>
                </div>

                <div class="table-responsive mb-3">
                    <table class="table table-sm table-striped table-bordered mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>Product</th>
                                <th>Units Sold</th>
                                <th>Stock</th>
                                <th class="text-end">Revenue</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($bestSelling)): ?>
                                <?php foreach ($bestSelling as $row): ?>
                                <tr>
                                    <td><?= e($row['fld_product_name']) ?></td>
                                    <td><span class="badge bg-primary"><?= (int) $row['units_sold'] ?></span></td>
                                    <td><?= (int) $row['current_stock'] ?></td>
                                    <td class="text-end fw-semibold"><?= money($row['total_revenue']) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="4" class="text-center text-muted">No product sales recorded yet.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="card bg-light border-0">
                    <div class="card-body">
                        <h6 class="fw-bold text-success mb-2">
                            <i class="bi bi-stars me-1"></i>Gemini AI Product Performance Insights
                        </h6>
                        <?php if (!empty($aiResult['best_selling_summary'])): ?>
                            <p class="small mb-2"><?= e($aiResult['best_selling_summary']) ?></p>
                            <?php if (!empty($aiResult['best_selling_points']) && is_array($aiResult['best_selling_points'])): ?>
                                <ul class="small mb-0 ps-3">
                                    <?php foreach ($aiResult['best_selling_points'] as $pt): ?>
                                        <li><?= e($pt) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        <?php else: ?>
                            <p class="small text-muted mb-0">AI narrative unavailable.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if (!empty($aiResult['model_used'])): ?>
<div class="text-end text-muted small mt-3">
    Generated live via Google Gemini API (<code><?= e($aiResult['model_used']) ?></code>) at <?= date('d M Y, H:i:s') ?> MYT
</div>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const monthlyLabels = <?= json_encode(array_column($monthlySales, 'sale_month')) ?>;
    const monthlyRevenue = <?= json_encode(array_map('floatval', array_column($monthlySales, 'total_revenue'))) ?>;

    const monthlyCanvas = document.getElementById('monthlySalesChart');
    if (monthlyCanvas) {
        new Chart(monthlyCanvas, {
            type: 'bar',
            data: {
                labels: monthlyLabels,
                datasets: [{
                    label: 'Revenue (RM)',
                    data: monthlyRevenue,
                    backgroundColor: 'rgba(13, 110, 253, 0.75)',
                    borderColor: 'rgba(13, 110, 253, 1)',
                    borderWidth: 1,
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true } }
            }
        });
    }

    const productLabels = <?= json_encode(array_column($bestSelling, 'fld_product_name')) ?>;
    const productUnits = <?= json_encode(array_map('intval', array_column($bestSelling, 'units_sold'))) ?>;

    const bestCanvas = document.getElementById('bestSellingChart');
    if (bestCanvas) {
        new Chart(bestCanvas, {
            type: 'bar',
            data: {
                labels: productLabels,
                datasets: [{
                    label: 'Units Sold',
                    data: productUnits,
                    backgroundColor: 'rgba(25, 135, 84, 0.75)',
                    borderColor: 'rgba(25, 135, 84, 1)',
                    borderWidth: 1,
                    borderRadius: 4
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { x: { beginAtZero: true, ticks: { precision: 0 } } }
            }
        });
    }
});
</script>

<?php require __DIR__ . '/toast.php'; ?>

<?php
$content = ob_get_clean();
require_once 'layout.php';
?>
