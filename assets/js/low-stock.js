document.addEventListener("DOMContentLoaded", () => {
  const pageRoot = document.getElementById("lowStockPage");
  if (!pageRoot) return;

  const alertBox = document.getElementById("lowStockAlertBox");
  const tableBody = document.getElementById("lowStockTableBody");
  const emptyState = document.getElementById("lowStockEmptyState");
  const countValueEl = document.getElementById("lowStockCountValue");
  const refreshBtn = document.getElementById("refreshLowStockBtn");

  async function loadLowStock() {
    App.hideAlert(alertBox);
    try {
      const res = await App.apiFetch("api/notifications/low-stock.php");
      const items = res.data?.items || [];

      if (countValueEl) {
        countValueEl.textContent = String(items.length);
      }

      if (!items.length) {
        tableBody.innerHTML = "";
        emptyState.classList.remove("hidden");
      } else {
        emptyState.classList.add("hidden");
        tableBody.innerHTML = items
          .map(
            (item) => `
                    <tr>
                        <td><strong>${App.escapeHtml(item.item_name)}</strong></td>
                        <td>${App.escapeHtml(item.category_name)}</td>
                        <td class="text-right"><strong>${item.quantity}</strong></td>
                        <td class="text-right">${item.low_stock_threshold}</td>
                        <td>${App.stockBadgeHtml(item.stock_status, item.stock_status_label)}</td>
                        <td>
                            <a href="${App.apiUrl("pages/storekeeper/inventory.php")}" class="btn btn-outline btn-sm">
                                Restock in Inventory
                            </a>
                        </td>
                    </tr>
                `,
          )
          .join("");
      }

      await App.refreshNavLowStockBadge();
    } catch (err) {
      App.showAlert(
        alertBox,
        err.message || "Unable to load low-stock notifications.",
        "error",
      );
    }
  }

  if (refreshBtn) {
    refreshBtn.addEventListener("click", loadLowStock);
  }

  loadLowStock();
});
