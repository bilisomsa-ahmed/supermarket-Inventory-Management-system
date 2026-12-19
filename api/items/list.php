<?php

require_once __DIR__ . '/../../includes/auth.php';

requireHttpMethod('GET');
requireRole(['storekeeper', 'manager'], true);

$search = (string) ($_GET['q'] ?? $_GET['search'] ?? '');
$categoryId = (int) ($_GET['category_id'] ?? 0);

try {
    $pdo = getDbConnection();
    $items = fetchInventoryItems($pdo, $search, $categoryId);

    jsonResponse(true, 'Inventory items loaded.', [
        'items' => $items,
        'count' => count($items),
    ], 200);
} catch (Throwable $e) {
    error_log('Inventory list error: ' . $e->getMessage());
    jsonResponse(false, 'Unable to load inventory items.', null, 500);
}
