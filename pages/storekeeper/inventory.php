<?php

require_once __DIR__ . '/../../includes/auth.php';
$user = requireRole('storekeeper');

$pageTitle = 'Inventory Management';
$activeNav = 'inventory';
$pageScripts = ['assets/js/inventory.js'];
require_once __DIR__ . '/../../includes/header.php';
?>

<div id="inventoryPage" data-can-edit="1">
    <div id="inventoryAlert" class="alert hidden" role="alert"></div>

    <section class="card">
        <div class="card-header">
            <h2 class="card-title">Register New Item</h2>
        </div>

        <form id="createItemForm" class="stack-form" novalidate>
            <div class="form-grid">
                <div class="form-group">
                    <label for="createItemName">Item Name</label>
                    <input type="text" id="createItemName" name="item_name" placeholder="e.g., Fresh Milk 1L" required>
                    <span class="field-error" data-error-for="item_name"></span>
                </div>

                <div class="form-group">
                    <label for="createCategory">Category</label>
                    <select id="createCategory" name="category_id" required>
                        <option value="">Loading categories...</option>
                    </select>
                    <span class="field-error" data-error-for="category_id"></span>
                </div>

                <div class="form-group">
                    <label for="createPrice">Unit Price (ETB)</label>
                    <input type="number" id="createPrice" name="price" min="0" step="0.01" placeholder="0.00" required>
                    <span class="field-error" data-error-for="price"></span>
                </div>

                <div class="form-group">
                    <label for="createQuantity">Initial Quantity</label>
                    <input type="number" id="createQuantity" name="quantity" min="0" step="1" placeholder="0" required>
                    <span class="field-error" data-error-for="quantity"></span>
                </div>

                <div class="form-group">
                    <label for="createThreshold">Low-Stock Threshold</label>
                    <input type="number" id="createThreshold" name="low_stock_threshold" min="0" step="1" value="10" required>
                    <span class="field-error" data-error-for="low_stock_threshold"></span>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Register Item</button>
            </div>
        </form>
    </section>

    <section class="card">
        <div class="card-header">
            <h2 class="card-title">Current Inventory</h2>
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
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="inventoryTableBody">
                    <tr>
                        <td colspan="7" class="text-center text-muted">Loading inventory...</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div id="inventoryEmpty" class="empty-state hidden" style="margin-top: 1rem;">
            No inventory items match your search criteria.
        </div>
    </section>
</div>

<div id="editItemModal" class="modal-backdrop hidden" role="dialog" aria-modal="true" aria-labelledby="editModalTitle">
    <div class="modal-card">
        <div class="card-header">
            <h2 class="card-title" id="editModalTitle">Update Inventory Item</h2>
            <button type="button" class="btn btn-outline btn-sm" id="closeEditModalBtn">Close</button>
        </div>

        <form id="editItemForm" class="stack-form" novalidate>
            <input type="hidden" name="item_id">

            <div class="form-group">
                <label for="editItemName">Item Name</label>
                <input type="text" id="editItemName" name="item_name" required>
                <span class="field-error" data-error-for="item_name"></span>
            </div>

            <div class="form-group">
                <label for="editCategory">Category</label>
                <select id="editCategory" name="category_id" required></select>
                <span class="field-error" data-error-for="category_id"></span>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label for="editPrice">Unit Price (ETB)</label>
                    <input type="number" id="editPrice" name="price" min="0" step="0.01" required>
                    <span class="field-error" data-error-for="price"></span>
                </div>

                <div class="form-group">
                    <label for="editQuantity">Quantity</label>
                    <input type="number" id="editQuantity" name="quantity" min="0" step="1" required>
                    <span class="field-error" data-error-for="quantity"></span>
                </div>

                <div class="form-group">
                    <label for="editThreshold">Low-Stock Threshold</label>
                    <input type="number" id="editThreshold" name="low_stock_threshold" min="0" step="1" required>
                    <span class="field-error" data-error-for="low_stock_threshold"></span>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Save Changes</button>
                <button type="button" class="btn btn-outline" id="cancelEditBtn">Cancel</button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
