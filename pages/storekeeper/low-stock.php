<?php
/**
 * Storekeeper Low-Stock Notifications Page
 * Owner: Member 4 (Rahmet Hussen)
 */

require_once __DIR__ . '/../../includes/auth.php';
$user = requireRole('storekeeper');

$pageTitle = 'Low-Stock Alerts';
$activeNav = 'low_stock';
$pageScripts = ['assets/js/low-stock.js'];
require_once __DIR__ . '/../../includes/header.php';
?>

<div id="lowStockPage">
    <div id="lowStockAlertBox" class="alert hidden" role="alert"></div>

    <section class="stats-grid">
        <div class="stat-card is-warning">
            <div class="stat-label">Items Requiring Attention</div>
            <div class="stat-value" id="lowStockCountValue">0</div>
            <div class="stat-sub">Quantity is at or below the configured threshold</div>
        </div>
    </section>

    <section class="card">
        <div class="card-header">
            <h2 class="card-title">Low-Stock Item List</h2>
            <button type="button" class="btn btn-outline btn-sm" id="refreshLowStockBtn">Refresh Alerts</button>
        </div>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Item Name</th>
                        <th>Category</th>
                        <th class="text-right">Current Quantity</th>
                        <th class="text-right">Threshold</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="lowStockTableBody">
                    <tr>
                        <td colspan="6" class="text-center text-muted">Loading low-stock items...</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div id="lowStockEmptyState" class="empty-state hidden" style="margin-top: 1rem;">
            Great news! No items are currently at or below their low-stock threshold.
        </div>
    </section>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
