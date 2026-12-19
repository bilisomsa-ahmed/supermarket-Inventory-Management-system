<?php

require_once __DIR__ . '/../../includes/auth.php';
$user = requireRole('manager');

$pageTitle = 'Sales & Stock Reports';
$activeNav = 'reports';
$pageStyles = ['assets/css/print.css'];
$pageScripts = ['assets/js/reports.js'];
require_once __DIR__ . '/../../includes/header.php';
?>

<div class="print-only">
    <h2>JIT Supermarket Inventory Management System</h2>
    <p id="printReportMeta"></p>
</div>

<div id="reportAlert" class="alert hidden no-print" role="alert"></div>

<section class="card no-print">
    <div class="card-header">
        <h2 class="card-title">Report Controls</h2>
        <button type="button" class="btn btn-outline btn-sm" id="printReportBtn">Print Report</button>
    </div>

    <form id="reportFilterForm" class="stack-form">
        <div class="form-grid">
            <div class="form-group">
                <label for="reportType">Report Type</label>
                <select id="reportType" name="report_type">
                    <option value="sales">Sales Report (by Date Range)</option>
                    <option value="stock">Current Stock Status Report</option>
                </select>
            </div>

            <div id="dateRangeFields" class="form-grid" style="grid-column: span 2;">
                <div class="form-group">
                    <label for="startDate">Start Date</label>
                    <input type="date" id="startDate" name="start_date">
                </div>

                <div class="form-group">
                    <label for="endDate">End Date</label>
                    <input type="date" id="endDate" name="end_date">
                </div>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Generate Report</button>
            <button type="button" class="btn btn-outline btn-sm" data-date-preset="today">Today</button>
            <button type="button" class="btn btn-outline btn-sm" data-date-preset="last7">Last 7 Days</button>
            <button type="button" class="btn btn-outline btn-sm" data-date-preset="month">This Month</button>
        </div>
    </form>
</section>

<!-- Sales Report Section -->
<section id="salesReportSection" class="hidden">
    <div class="stats-grid" id="salesReportSummary"></div>

    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Sales Transaction Details</h2>
        </div>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Sale #</th>
                        <th>Date &amp; Time</th>
                        <th>Cashier</th>
                        <th>Item</th>
                        <th>Category</th>
                        <th class="text-right">Qty</th>
                        <th class="text-right">Unit Price</th>
                        <th class="text-right">Line Total</th>
                    </tr>
                </thead>
                <tbody id="salesReportBody"></tbody>
                <tfoot id="salesReportFoot"></tfoot>
            </table>
        </div>

        <div id="salesReportEmpty" class="empty-state hidden" style="margin-top: 1rem;">
            No sales records exist for the selected date range.
        </div>
    </div>
</section>


<section id="stockReportSection" class="hidden">
    <div class="stats-grid" id="stockReportSummary"></div>

    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Current Stock Report</h2>
        </div>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Item Name</th>
                        <th>Category</th>
                        <th class="text-right">Unit Price</th>
                        <th class="text-right">Quantity</th>
                        <th class="text-right">Threshold</th>
                        <th class="text-right">Stock Value</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody id="stockReportBody"></tbody>
                <tfoot id="stockReportFoot"></tfoot>
            </table>
        </div>

        <div id="stockReportEmpty" class="empty-state hidden" style="margin-top: 1rem;">
            No inventory items found.
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
