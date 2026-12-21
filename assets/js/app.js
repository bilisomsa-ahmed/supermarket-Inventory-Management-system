/**
 * Shared Frontend Utilities
 * Owner: Member 4 (Rahmet Hussen)
 * Handles base URL resolution, CSRF-protected fetch(), escaping, and alerts.
 */

window.App = (function () {
    function getBaseUrl() {
        const meta = document.querySelector('meta[name="app-base"]');
        return meta ? meta.getAttribute('content') || '' : '';
    }

    function getCsrfToken() {
        const meta = document.querySelector('meta[name="csrf-token"]');
        return meta ? meta.getAttribute('content') || '' : '';
    }

    function apiUrl(path) {
        const clean = String(path || '').replace(/^\/+/, '');
        const base = getBaseUrl();
        return base + '/' + clean;
    }

    function escapeHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function formatMoney(value) {
        const num = Number(value || 0);
        return num.toLocaleString('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2,
        }) + ' ETB';
    }

    async function apiFetch(path, options = {}) {
        const method = (options.method || 'GET').toUpperCase();
        const headers = Object.assign({}, options.headers || {});

        if (method !== 'GET' && method !== 'HEAD') {
            headers['X-CSRF-Token'] = getCsrfToken();
            if (options.body && typeof options.body === 'object' && !(options.body instanceof FormData)) {
                headers['Content-Type'] = 'application/json';
                options.body = JSON.stringify(options.body);
            }
        }

        const response = await fetch(apiUrl(path), Object.assign({}, options, {
            method,
            headers,
            credentials: 'same-origin',
        }));

        let payload = null;
        try {
            payload = await response.json();
        } catch (err) {
            payload = { success: false, message: 'Unexpected server response.' };
        }

        if (response.status === 401) {
            window.location.href = apiUrl('login.php');
            throw new Error(payload.message || 'Session expired. Redirecting to login...');
        }

        if (!response.ok || !payload.success) {
            const error = new Error(payload.message || 'Request failed.');
            error.status = response.status;
            error.data = payload.data || null;
            throw error;
        }

        return payload;
    }

    function showAlert(container, message, type = 'success') {
        if (!container) return;
        container.className = 'alert alert-' + type;
        container.textContent = message;
        container.classList.remove('hidden');
    }

    function hideAlert(container) {
        if (!container) return;
        container.classList.add('hidden');
        container.textContent = '';
    }

    function clearFieldErrors(formElement) {
        if (!formElement) return;
        formElement.querySelectorAll('.field-error').forEach((el) => {
            el.textContent = '';
        });
        formElement.querySelectorAll('.input-error').forEach((el) => {
            el.classList.remove('input-error');
        });
    }

    function showFieldErrors(formElement, errors) {
        if (!formElement || !errors) return;
        Object.keys(errors).forEach((field) => {
            const input = formElement.querySelector('[name="' + field + '"]');
            const errorSpan = formElement.querySelector('[data-error-for="' + field + '"]');
            if (input) input.classList.add('input-error');
            if (errorSpan) errorSpan.textContent = errors[field];
        });
    }

    function stockBadgeHtml(statusKey, statusLabel) {
        let cls = 'badge-success';
        if (statusKey === 'out_of_stock') cls = 'badge-danger';
        else if (statusKey === 'low_stock') cls = 'badge-warning';
        return '<span class="badge ' + cls + '">' + escapeHtml(statusLabel) + '</span>';
    }

    async function refreshNavLowStockBadge() {
        const badge = document.getElementById('navLowStockBadge');
        if (!badge) return;
        try {
            const res = await apiFetch('api/notifications/low-stock.php');
            const count = Number(res.data?.count ?? 0);
            badge.textContent = String(count);
            badge.classList.toggle('has-alerts', count > 0);
        } catch (err) {
            // Keep existing badge count if background refresh fails
        }
    }

    // Mobile sidebar toggle
    document.addEventListener('DOMContentLoaded', () => {
        const toggleBtn = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('appSidebar');
        if (toggleBtn && sidebar) {
            toggleBtn.addEventListener('click', () => {
                sidebar.classList.toggle('is-open');
            });
        }
    });

    return {
        apiUrl,
        apiFetch,
        escapeHtml,
        formatMoney,
        showAlert,
        hideAlert,
        clearFieldErrors,
        showFieldErrors,
        stockBadgeHtml,
        refreshNavLowStockBadge,
    };
})();
