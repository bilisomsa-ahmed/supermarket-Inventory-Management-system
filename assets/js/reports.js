
document.addEventListener('DOMContentLoaded', () => {
    const reportForm = document.getElementById('reportFilterForm');
    if (!reportForm) return;

    const reportTypeSelect = document.getElementById('reportType');
    const dateRangeFields = document.getElementById('dateRangeFields');
    const startDateInput = document.getElementById('startDate');
    const endDateInput = document.getElementById('endDate');
    const alertBox = document.getElementById('reportAlert');
    const printBtn = document.getElementById('printReportBtn');
    const printHeaderMeta = document.getElementById('printReportMeta');

    const salesReportSection = document.getElementById('salesReportSection');
    const salesSummaryEl = document.getElementById('salesReportSummary');
    const salesTableBody = document.getElementById('salesReportBody');
    const salesTableFoot = document.getElementById('salesReportFoot');
    const salesEmptyEl = document.getElementById('salesReportEmpty');

    const stockReportSection = document.getElementById('stockReportSection');
    const stockSummaryEl = document.getElementById('stockReportSummary');
    const stockTableBody = document.getElementById('stockReportBody');
    const stockTableFoot = document.getElementById('stockReportFoot');
    const stockEmptyEl = document.getElementById('stockReportEmpty');

    function toIsoDate(date) {
        const y = date.getFullYear();
        const m = String(date.getMonth() + 1).padStart(2, '0');
        const d = String(date.getDate()).padStart(2, '0');
        return `${y}-${m}-${d}`;
    }

    function applyDatePreset(preset) {
        const today = new Date();
        let start = new Date(today);

        if (preset === 'last7') {
            start.setDate(today.getDate() - 6);
        } else if (preset === 'month') {
            start = new Date(today.getFullYear(), today.getMonth(), 1);
        }

        startDateInput.value = toIsoDate(start);
        endDateInput.value = toIsoDate(today);
    }

    function toggleDateFields() {
        const isSales = reportTypeSelect.value === 'sales';
        dateRangeFields.classList.toggle('hidden', !isSales);
    }

    async function generateReport() {
        App.hideAlert(alertBox);
        const type = reportTypeSelect.value;

        if (type === 'sales') {
            const start = startDateInput.value;
            const end = endDateInput.value;

            if (!start || !end) {
                App.showAlert(alertBox, 'Please choose both a start date and an end date.', 'error');
                return;
            }
            if (start > end) {
                App.showAlert(alertBox, 'Start date cannot be later than end date.', 'error');
                return;
            }

            try {
                const params = new URLSearchParams({ start_date: start, end_date: end });
                const res = await App.apiFetch('api/reports/sales.php?' + params.toString());
                renderSalesReport(res.data);
            } catch (err) {
                App.showAlert(alertBox, err.message || 'Unable to generate sales report.', 'error');
            }
        } else {
            try {
                const res = await App.apiFetch('api/reports/stock.php');
                renderStockReport(res.data);
            } catch (err) {
                App.showAlert(alertBox, err.message || 'Unable to generate stock report.', 'error');
            }
        }
    }

    function renderSalesReport(data) {
        stockReportSection.classList.add('hidden');
        salesReportSection.classList.remove('hidden');

        const summary = data.summary || {};
        const records = data.records || [];

        if (printHeaderMeta) {
            printHeaderMeta.textContent = `Sales Report | Period: ${data.start_date} to ${data.end_date}`;
        }

        salesSummaryEl.innerHTML = `
            <div class="stat-card is-primary">
                <div class="stat-label">Transactions</div>
                <div class="stat-value">${summary.total_transactions ?? 0}</div>
            </div>
            <div class="stat-card is-success">
                <div class="stat-label">Total Units Sold</div>
                <div class="stat-value">${summary.total_quantity_sold ?? 0}</div>
            </div>
            <div class="stat-card is-primary">
                <div class="stat-label">Total Sales Revenue</div>
                <div class="stat-value">${App.formatMoney(summary.total_revenue ?? 0)}</div>
            </div>
        `;

        if (!records.length) {
            salesTableBody.innerHTML = '';
            salesTableFoot.innerHTML = '';
            salesEmptyEl.classList.remove('hidden');
            return;
        }

        salesEmptyEl.classList.add('hidden');
        salesTableBody.innerHTML = records.map((row) => {
            const inactiveNote = row.cashier_status === 'inactive' ? ' <span class="badge badge-muted">Inactive</span>' : '';
            return `
                <tr>
                    <td>#${row.sale_id}</td>
                    <td>${App.escapeHtml(row.sale_date)}</td>
                    <td>${App.escapeHtml(row.cashier_name)}${inactiveNote}</td>
                    <td>${App.escapeHtml(row.item_name)}</td>
                    <td>${App.escapeHtml(row.category_name)}</td>
                    <td class="text-right">${row.quantity}</td>
                    <td class="text-right">${App.formatMoney(row.unit_price)}</td>
                    <td class="text-right"><strong>${App.formatMoney(row.line_total)}</strong></td>
                </tr>
            `;
        }).join('');

        salesTableFoot.innerHTML = `
            <tr>
                <td colspan="5">Period Totals (${App.escapeHtml(data.start_date)} to ${App.escapeHtml(data.end_date)})</td>
                <td class="text-right">${summary.total_quantity_sold}</td>
                <td></td>
                <td class="text-right">${App.formatMoney(summary.total_revenue)}</td>
            </tr>
        `;
    }

    function renderStockReport(data) {
        salesReportSection.classList.add('hidden');
        stockReportSection.classList.remove('hidden');

        const summary = data.summary || {};
        const items = data.items || [];

        if (printHeaderMeta) {
            printHeaderMeta.textContent = `Stock Status Report | Generated: ${data.generated_at || ''}`;
        }

        stockSummaryEl.innerHTML = `
            <div class="stat-card is-primary">
                <div class="stat-label">Distinct Items</div>
                <div class="stat-value">${summary.total_items ?? 0}</div>
            </div>
            <div class="stat-card is-success">
                <div class="stat-label">Total Stock Units</div>
                <div class="stat-value">${summary.total_units ?? 0}</div>
            </div>
            <div class="stat-card is-warning">
                <div class="stat-label">Low / Out of Stock</div>
                <div class="stat-value">${summary.low_stock_count ?? 0}</div>
                <div class="stat-sub">${summary.out_of_stock_count ?? 0} out of stock</div>
            </div>
            <div class="stat-card is-primary">
                <div class="stat-label">Inventory Valuation</div>
                <div class="stat-value">${App.formatMoney(summary.total_inventory_value ?? 0)}</div>
            </div>
        `;

        if (!items.length) {
            stockTableBody.innerHTML = '';
            stockTableFoot.innerHTML = '';
            stockEmptyEl.classList.remove('hidden');
            return;
        }

        stockEmptyEl.classList.add('hidden');
        stockTableBody.innerHTML = items.map((item) => `
            <tr>
                <td><strong>${App.escapeHtml(item.item_name)}</strong></td>
                <td>${App.escapeHtml(item.category_name)}</td>
                <td class="text-right">${App.formatMoney(item.price)}</td>
                <td class="text-right">${item.quantity}</td>
                <td class="text-right">${item.low_stock_threshold}</td>
                <td class="text-right">${App.formatMoney(item.stock_value)}</td>
                <td>${App.stockBadgeHtml(item.stock_status, item.stock_status_label)}</td>
            </tr>
        `).join('');

        stockTableFoot.innerHTML = `
            <tr>
                <td colspan="3">Inventory Totals (${summary.total_items} items)</td>
                <td class="text-right">${summary.total_units}</td>
                <td></td>
                <td class="text-right">${App.formatMoney(summary.total_inventory_value)}</td>
                <td></td>
            </tr>
        `;
    }

    reportTypeSelect.addEventListener('change', () => {
        toggleDateFields();
        generateReport();
    });

    document.querySelectorAll('[data-date-preset]').forEach((btn) => {
        btn.addEventListener('click', () => {
            applyDatePreset(btn.dataset.datePreset);
            generateReport();
        });
    });

    reportForm.addEventListener('submit', (e) => {
        e.preventDefault();
        generateReport();
    });

    if (printBtn) {
        printBtn.addEventListener('click', () => window.print());
    }

    applyDatePreset('last7');
    toggleDateFields();
    generateReport();
});
