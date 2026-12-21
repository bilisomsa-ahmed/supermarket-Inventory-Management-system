<?php


require_once __DIR__ . '/../../includes/auth.php';
$user = requireRole('storekeeper');

$pdo = getDbConnection();

$summaryStmt = $pdo->query(
    'SELECT COUNT(*) AS total_items,
            COALESCE(SUM(quantity), 0) AS total_units
     FROM items'
);
$inventoryStats = $summaryStmt->fetch();

$todayStmt = $pdo->query(
    'SELECT COUNT(*) AS today_sales_count,
            COALESCE(SUM(total_amount), 0.00) AS today_revenue
     FROM sales
     WHERE DATE(sale_date) = CURDATE()'
);
$todayStats = $todayStmt->fetch();

$lowStockItems = fetchLowStockItems($pdo);
$recentSalesStmt = $pdo->query(
    'SELECT s.sale_id, s.sale_date, s.total_amount, u.full_name AS recorded_by
     FROM sales s
     INNER JOIN users u ON u.user_id = s.user_id
     ORDER BY s.sale_date DESC, s.sale_id DESC
     LIMIT 5'
);
$recentSales = $recentSalesStmt->fetchAll();

$pageTitle = 'Storekeeper Dashboard';
$activeNav = 'dashboard';
require_once __DIR__ . '/../../includes/header.php';
?>

<section class="stats-grid">
    <div class="stat-card is-primary">
        <div class="stat-label">Registered Items</div>
        <div class="stat-value"><?= (int) ($inventoryStats['total_items'] ?? 0) ?></div>
        <div class="stat-sub">Distinct products in catalog</div>
    </div>

    <div class="stat-card is-success">
        <div class="stat-label">Total Stock Units</div>
        <div class="stat-value"><?= (int) ($inventoryStats['total_units'] ?? 0) ?></div>
        <div class="stat-sub">Current units on hand</div>
    </div>

    <div class="stat-card <?= count($lowStockItems) > 0 ? 'is-danger' : 'is-success' ?>">
        <div class="stat-label">Low-Stock Alerts</div>
        <div class="stat-value"><?= count($lowStockItems) ?></div>
        <div class="stat-sub">Items at or below threshold</div>
    </div>

    <div class="stat-card is-primary">
        <div class="stat-label">Today's Sales</div>
        <div class="stat-value"><?= h(number_format((float) ($todayStats['today_revenue'] ?? 0), 2)) ?> ETB</div>
        <div class="stat-sub"><?= (int) ($todayStats['today_sales_count'] ?? 0) ?> transaction(s) today</div>
    </div>
</section>

<div class="dashboard-grid">
    <section class="card">
        <div class="card-header">
            <h2 class="card-title">Low-Stock Notifications</h2>
            <a href="<?= h(appUrl('pages/storekeeper/low-stock.php')) ?>" class="btn btn-outline btn-sm">View All Alerts</a>
        </div>

        <?php if (count($lowStockItems) === 0): ?>
            <div class="empty-state">
                All inventory items are currently above their low-stock threshold.
            </div>
        <?php else: ?>
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th class="text-right">Qty</th>
                            <th class="text-right">Threshold</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (array_slice($lowStockItems, 0, 6) as $item): ?>
                            <tr>
                                <td><strong><?= h($item['item_name']) ?></strong></td>
                                <td class="text-right"><strong><?= (int) $item['quantity'] ?></strong></td>
                                <td class="text-right"><?= (int) $item['low_stock_threshold'] ?></td>
                                <td>
                                    <span class="badge <?= $item['stock_status'] === 'out_of_stock' ? 'badge-danger' : 'badge-warning' ?>">
                                        <?= h($item['stock_status_label']) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <section class="card">
        <div class="card-header">
            <h2 class="card-title">Quick Actions &amp; Recent Sales</h2>
            <div class="form-actions">
                <a href="<?= h(appUrl('pages/storekeeper/sales.php')) ?>" class="btn btn-primary btn-sm">Record Sale</a>
                <a href="<?= h(appUrl('pages/storekeeper/inventory.php')) ?>" class="btn btn-outline btn-sm">Manage Inventory</a>
            </div>
        </div>

        <?php if (count($recentSales) === 0): ?>
            <div class="empty-state">
                No sales have been recorded yet.
            </div>
        <?php else: ?>
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Sale #</th>
                            <th>Date</th>
                            <th>Recorded By</th>
                            <th class="text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentSales as $sale): ?>
                            <tr>
                                <td>#<?= (int) $sale['sale_id'] ?></td>
                                <td><?= h($sale['sale_date']) ?></td>
                                <td><?= h($sale['recorded_by']) ?></td>
                                <td class="text-right"><strong><?= h(number_format((float) $sale['total_amount'], 2)) ?> ETB</strong></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
