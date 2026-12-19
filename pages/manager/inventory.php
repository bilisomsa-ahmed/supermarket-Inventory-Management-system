<?php

require_once __DIR__ . '/../../includes/auth.php';
$user = requireRole('manager');

$pageTitle = 'View Inventory';
$activeNav = 'inventory';
$pageScripts = ['assets/js/inventory.js'];
require_once __DIR__ . '/../../includes/header.php';
?>

<div id="inventoryPage" data-can-edit="0">
    <div id="inventoryAlert" class="alert hidden" role="alert"></div>

    <section class="card">
        <div class="card-header">
            <h2 class="card-title">Supermarket Inventory (Read-Only)</h2>
            <span class="badge badge-primary" id="inventoryCount">0 items</span>
        </div>

        <form id="inventorySearchForm" class="filter-bar">
            <div class="form-group">
                <label for="searchQuery">Search by Item Name</label>
                <input type="text" id="searchQuery" placeholder="Type item name...">
            </div>

            <div class="form-group">
                <label for="searchCategory">Filter by Category</label>
                <select id="searchCategory">
                    <option value="0">All Categories</option>
                </select>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Search</button>
                <button type="button" class="btn btn-outline" id="resetSearchBtn">Reset</button>
            </div>
        </form>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Item Name</th>
                        <th>Category</th>
                        <th class="text-right">Price</th>
                        <th class="text-right">Quantity</th>
                        <th class="text-right">Threshold</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody id="inventoryTableBody">
                    <tr>
                        <td colspan="6" class="text-center text-muted">Loading inventory...</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div id="inventoryEmpty" class="empty-state hidden" style="margin-top: 1rem;">
            No inventory items match your search criteria.
        </div>
    </section>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
