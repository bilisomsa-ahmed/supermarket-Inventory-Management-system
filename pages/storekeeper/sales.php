<?php
/**
 * Storekeeper Sales Recording Page
 * Owner: Member 5 (Dangeso Tufa)
 */

require_once __DIR__ . '/../../includes/auth.php';
$user = requireRole('storekeeper');

$pageTitle = 'Record Sale';
$activeNav = 'sales';
$pageScripts = ['assets/js/sales.js'];
require_once __DIR__ . '/../../includes/header.php';
?>

<div id="salesAlert" class="alert hidden" role="alert"></div>
<div id="saleConfirmation" class="alert alert-success hidden" role="status"></div>

<section class="card">
    <div class="card-header">
        <h2 class="card-title">New Sales Transaction</h2>
        <button type="button" class="btn btn-outline btn-sm" id="addSaleLineBtn">+ Add Item Row</button>
    </div>

    <form id="salesForm" novalidate>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Item</th>
                        <th class="text-right">Available Stock</th>
                        <th class="text-right">Unit Price</th>
                        <th style="width: 130px;">Quantity Sold</th>
                        <th class="text-right">Line Total</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody id="saleLinesBody"></tbody>
            </table>
        </div>

        <div class="sale-total-bar">
            <div>
                <span class="text-muted">Overall Sale Total:</span>
                <div class="sale-grand-total" id="saleGrandTotal">0.00 ETB</div>
            </div>
            <button type="submit" class="btn btn-success" id="submitSaleBtn">Complete Sale</button>
        </div>
    </form>
</section>

<section class="card">
    <div class="card-header">
        <h2 class="card-title">Recent Sales</h2>
    </div>

    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Sale #</th>
                    <th>Date &amp; Time</th>
                    <th>Recorded By</th>
                    <th class="text-right">Units Sold</th>
                    <th class="text-right">Total Amount</th>
                </tr>
            </thead>
            <tbody id="recentSalesBody">
                <tr>
                    <td colspan="5" class="text-center text-muted">Loading recent sales...</td>
                </tr>
            </tbody>
        </table>
    </div>
</section>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>