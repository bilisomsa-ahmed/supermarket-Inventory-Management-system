<?php


require_once __DIR__ . '/../../includes/auth.php';

requireHttpMethod('GET');
requireRole('storekeeper', true);

try {
    $pdo = getDbConnection();
    $lowStockItems = fetchLowStockItems($pdo);

    jsonResponse(true, count($lowStockItems) > 0 ? 'Low-stock alerts loaded.' : 'All items are above their low-stock thresholds.', [
        'items' => $lowStockItems,
        'count' => count($lowStockItems),
    ], 200);
} catch (Throwable $e) {
    error_log('Low-stock notification error: ' . $e->getMessage());
    jsonResponse(false, 'Unable to load low-stock alerts.', null, 500);
}
