<?php


require_once __DIR__ . '/../../includes/auth.php';
$user = requireRole('manager');

$pdo = getDbConnection();

$invStats = $pdo->query(
    'SELECT COUNT(*) AS total_items,
            COALESCE(SUM(quantity), 0) AS total_units,
            COALESCE(SUM(price * quantity), 0.00) AS total_value,
            SUM(CASE WHEN quantity <= low_stock_threshold THEN 1 ELSE 0 END) AS low_stock_count
     FROM items'
)->fetch();

$salesStats = $pdo->query(
    'SELECT COUNT(*) AS today_count,
            COALESCE(SUM(total_amount), 0.00) AS today_revenue
     FROM sales
     WHERE DATE(sale_date) = CURDATE()'
)->fetch();

$staffStats = $pdo->query(
    "SELECT COUNT(*) AS active_users FROM users WHERE status = 'active'"
)->fetch();

$recentSales = $pdo->query(
    'SELECT s.sale_id, s.sale_date, s.total_amount, u.full_name AS recorded_by
     FROM sales s
     INNER JOIN users u ON u.user_id = s.user_id
     ORDER BY s.sale_date DESC, s.sale_id DESC
     LIMIT 6'
)->fetchAll();

$pageTitle = 'Manager Dashboard';
$activeNav = 'dashboard';
require_once __DIR__ . '/../../includes/header.php';
?>

<section class="stats-grid">
    <div class="stat-card is-primary">
        <div class="stat-label">Inventory Valuation</div>
        <div class="stat-value"><?= h(number_format((float) ($invStats['total_value'] ?? 0), 2)) ?> ETB</div>
        <div class="stat-sub"><?= (int) ($invStats['total_items'] ?? 0) ?> items / <?= (int) ($invStats['total_units'] ?? 0) ?> units</div>
    </div>

    <div class="stat-card <?= ((int) ($invStats['low_stock_count'] ?? 0)) > 0 ? 'is-warning' : 'is-success' ?>">
        <div class="stat-label">Low-Stock Items</div>
        <div class="stat-value"><?= (int) ($invStats['low_stock_count'] ?? 0) ?></div>
        <div class="stat-sub">At or below threshold</div>
    </div>

    <div class="stat-card is-success">
        <div class="stat-label">Today's Revenue</div>
        <div class="stat-value"><?= h(number_format((float) ($salesStats['today_revenue'] ?? 0), 2)) ?> ETB</div>
        <div class="stat-sub"><?= (int) ($salesStats['today_count'] ?? 0) ?> sale(s) today</div>
    </div>

    <div class="stat-card is-primary">
        <div class="stat-label">Active Staff Accounts</div>
        <div class="stat-value"><?= (int) ($staffStats['active_users'] ?? 0) ?></div>
        <div class="stat-sub">Storekeepers &amp; Managers</div>
    </div>
</section>

<div class="dashboard-grid">
    <section class="card">
        <div class="card-header">
            <h2 class="card-title">Recent Sales Activity</h2>
            <a href="<?= h(appUrl('pages/manager/reports.php')) ?>" class="btn btn-primary btn-sm">Open Reports</a>
        </div>

        <?php if (count($recentSales) === 0): ?>
            <div class="empty-state">No sales transactions recorded yet.</div>
        <?php else: ?>
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Sale #</th>
                            <th>Date</th>
                            <th>Cashier</th>
                            <th class="text-right">Amount</th>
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

    <section class="card">
        <div class="card-header">
            <h2 class="card-title">Management Controls</h2>
        </div>
        <p class="text-muted">Access your Store Manager responsibilities directly:</p>
        <div class="stack-form">
            <a href="<?= h(appUrl('pages/manager/reports.php')) ?>" class="btn btn-primary">Generate Sales &amp; Stock Reports</a>
            <a href="<?= h(appUrl('pages/manager/users.php')) ?>" class="btn btn-outline">Manage Staff Accounts</a>
            <a href="<?= h(appUrl('pages/manager/inventory.php')) ?>" class="btn btn-outline">View &amp; Search Inventory</a>
        </div>
    </section>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
