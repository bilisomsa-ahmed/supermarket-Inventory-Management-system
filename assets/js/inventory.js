/**
 * Inventory Management & Search Behavior
 * Owner: Member 2 (Bilisummaa Getachew)
 * Supports both Storekeeper (read + register + update) and Manager (read-only).
 */

document.addEventListener('DOMContentLoaded', () => {
    const pageRoot = document.getElementById('inventoryPage');
    if (!pageRoot) return;

    const canEdit = pageRoot.dataset.canEdit === '1';
    const alertBox = document.getElementById('inventoryAlert');
    const tableBody = document.getElementById('inventoryTableBody');
    const emptyState = document.getElementById('inventoryEmpty');
    const itemCountEl = document.getElementById('inventoryCount');

    const searchInput = document.getElementById('searchQuery');
    const categoryFilter = document.getElementById('searchCategory');
    const searchForm = document.getElementById('inventorySearchForm');
    const resetSearchBtn = document.getElementById('resetSearchBtn');

    // Create form elements (storekeeper only)
    const createForm = document.getElementById('createItemForm');
    const createCategorySelect = document.getElementById('createCategory');

    // Edit modal elements (storekeeper only)
    const editModal = document.getElementById('editItemModal');
    const editForm = document.getElementById('editItemForm');
    const editCategorySelect = document.getElementById('editCategory');
    const closeEditModalBtn = document.getElementById('closeEditModalBtn');
    const cancelEditBtn = document.getElementById('cancelEditBtn');

    let itemsById = {};

    async function loadCategories() {
        try {
            const res = await App.apiFetch('api/items/categories.php');
            const categories = res.data?.categories || [];
            const optionsHtml = categories
                .map((cat) => `<option value="${cat.category_id}">${App.escapeHtml(cat.category_name)}</option>`)
                .join('');

            if (categoryFilter) {
                categoryFilter.innerHTML = '<option value="0">All Categories</option>' + optionsHtml;
            }
            if (createCategorySelect) {
                createCategorySelect.innerHTML = '<option value="">Select category...</option>' + optionsHtml;
            }
            if (editCategorySelect) {
                editCategorySelect.innerHTML = '<option value="">Select category...</option>' + optionsHtml;
            }
        } catch (err) {
            App.showAlert(alertBox, err.message || 'Failed to load categories.', 'error');
        }
    }

    async function loadInventory() {
        const q = searchInput ? searchInput.value.trim() : '';
        const categoryId = categoryFilter ? categoryFilter.value : '0';
        const params = new URLSearchParams();
        if (q !== '') params.set('q', q);
        if (categoryId && categoryId !== '0') params.set('category_id', categoryId);

        const endpoint = params.toString()
            ? 'api/items/search.php?' + params.toString()
            : 'api/items/list.php';

        try {
            const res = await App.apiFetch(endpoint);
            const items = res.data?.items || [];
            renderInventoryTable(items);
        } catch (err) {
            App.showAlert(alertBox, err.message || 'Unable to load inventory.', 'error');
        }
    }

    function renderInventoryTable(items) {
        itemsById = {};
        if (itemCountEl) {
            itemCountEl.textContent = items.length + (items.length === 1 ? ' item' : ' items');
        }

        if (!items.length) {
            tableBody.innerHTML = '';
            emptyState.classList.remove('hidden');
            return;
        }

        emptyState.classList.add('hidden');
        tableBody.innerHTML = items.map((item) => {
            itemsById[item.item_id] = item;
            const actionCol = canEdit
                ? `<td><button type="button" class="btn btn-outline btn-sm edit-item-btn" data-id="${item.item_id}">Edit</button></td>`
                : '';

            return `
                <tr>
                    <td><strong>${App.escapeHtml(item.item_name)}</strong></td>
                    <td>${App.escapeHtml(item.category_name)}</td>
                    <td class="text-right">${App.formatMoney(item.price)}</td>
                    <td class="text-right">${item.quantity}</td>
                    <td class="text-right">${item.low_stock_threshold}</td>
                    <td>${App.stockBadgeHtml(item.stock_status, item.stock_status_label)}</td>
                    ${actionCol}
                </tr>
            `;
        }).join('');
    }

    function validateClientItemForm(formEl) {
        const errors = {};
        const name = formEl.item_name.value.trim();
        const categoryId = Number(formEl.category_id.value);
        const price = formEl.price.value;
        const quantity = formEl.quantity.value;
        const threshold = formEl.low_stock_threshold.value;

        if (!name) errors.item_name = 'Item name is required.';
        if (!categoryId || categoryId <= 0) errors.category_id = 'Please select a category.';
        if (price === '' || Number.isNaN(Number(price)) || Number(price) < 0) {
            errors.price = 'Price must be 0 or greater.';
        }
        if (quantity === '' || !Number.isInteger(Number(quantity)) || Number(quantity) < 0) {
            errors.quantity = 'Quantity must be a whole number (0 or greater).';
        }
        if (threshold !== '' && (!Number.isInteger(Number(threshold)) || Number(threshold) < 0)) {
            errors.low_stock_threshold = 'Threshold must be a whole number (0 or greater).';
        }

        return errors;
    }

    if (searchForm) {
        searchForm.addEventListener('submit', (e) => {
            e.preventDefault();
            loadInventory();
        });
    }

    if (categoryFilter) {
        categoryFilter.addEventListener('change', loadInventory);
    }

    if (resetSearchBtn) {
        resetSearchBtn.addEventListener('click', () => {
            if (searchInput) searchInput.value = '';
            if (categoryFilter) categoryFilter.value = '0';
            loadInventory();
        });
    }

    if (canEdit && createForm) {
        createForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            App.hideAlert(alertBox);
            App.clearFieldErrors(createForm);

            const clientErrors = validateClientItemForm(createForm);
            if (Object.keys(clientErrors).length > 0) {
                App.showFieldErrors(createForm, clientErrors);
                App.showAlert(alertBox, 'Please correct the highlighted fields.', 'error');
                return;
            }

            const submitBtn = createForm.querySelector('button[type="submit"]');
            submitBtn.disabled = true;

            try {
                const res = await App.apiFetch('api/items/create.php', {
                    method: 'POST',
                    body: {
                        item_name: createForm.item_name.value.trim(),
                        category_id: Number(createForm.category_id.value),
                        price: createForm.price.value,
                        quantity: Number(createForm.quantity.value),
                        low_stock_threshold: createForm.low_stock_threshold.value === ''
                            ? 10
                            : Number(createForm.low_stock_threshold.value),
                    },
                });

                createForm.reset();
                createForm.low_stock_threshold.value = '10';
                App.showAlert(alertBox, res.message, 'success');
                await loadInventory();
                await App.refreshNavLowStockBadge();
            } catch (err) {
                if (err.data?.errors) {
                    App.showFieldErrors(createForm, err.data.errors);
                }
                App.showAlert(alertBox, err.message, 'error');
            } finally {
                submitBtn.disabled = false;
            }
        });
    }

    if (canEdit && editModal && editForm) {
        function openEditModal(item) {
            App.clearFieldErrors(editForm);
            editForm.item_id.value = item.item_id;
            editForm.item_name.value = item.item_name;
            editForm.category_id.value = item.category_id;
            editForm.price.value = item.price;
            editForm.quantity.value = item.quantity;
            editForm.low_stock_threshold.value = item.low_stock_threshold;
            editModal.classList.remove('hidden');
        }

        function closeEditModal() {
            editModal.classList.add('hidden');
        }

        tableBody.addEventListener('click', (e) => {
            const btn = e.target.closest('.edit-item-btn');
            if (!btn) return;
            const item = itemsById[btn.dataset.id];
            if (item) openEditModal(item);
        });

        if (closeEditModalBtn) closeEditModalBtn.addEventListener('click', closeEditModal);
        if (cancelEditBtn) cancelEditBtn.addEventListener('click', closeEditModal);

        editModal.addEventListener('click', (e) => {
            if (e.target === editModal) closeEditModal();
        });

        editForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            App.hideAlert(alertBox);
            App.clearFieldErrors(editForm);

            const clientErrors = validateClientItemForm(editForm);
            if (Object.keys(clientErrors).length > 0) {
                App.showFieldErrors(editForm, clientErrors);
                return;
            }

            const submitBtn = editForm.querySelector('button[type="submit"]');
            submitBtn.disabled = true;

            try {
                const res = await App.apiFetch('api/items/update.php', {
                    method: 'POST',
                    body: {
                        item_id: Number(editForm.item_id.value),
                        item_name: editForm.item_name.value.trim(),
                        category_id: Number(editForm.category_id.value),
                        price: editForm.price.value,
                        quantity: Number(editForm.quantity.value),
                        low_stock_threshold: Number(editForm.low_stock_threshold.value),
                    },
                });

                closeEditModal();
                App.showAlert(alertBox, res.message, 'success');
                await loadInventory();
                await App.refreshNavLowStockBadge();
            } catch (err) {
                if (err.data?.errors) {
                    App.showFieldErrors(editForm, err.data.errors);
                }
                App.showAlert(alertBox, err.message, 'error');
            } finally {
                submitBtn.disabled = false;
            }
        });
    }

    (async function init() {
        await loadCategories();
        await loadInventory();
    })();
});
