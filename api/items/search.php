<?php

require_once __DIR__ . '/../../includes/auth.php';

requireHttpMethod('GET');
requireRole(['storekeeper', 'manager'], true);

$query = (string) ($_GET['q'] ?? $_GET['search'] ?? '');
$categoryId = (int) ($_GET['category_id'] ?? 0);

try {
    $pdo = getDbConnection();
    $items = fetchInventoryItems($pdo, $query, $categoryId);

    jsonResponse(true, count($items) > 0 ? 'Matching items found.' : 'No matching items found.', [
        'items' => $items,
        'count' => count($items),
    ], 200);
} catch (Throwable $e) {
    error_log('Inventory search error: ' . $e->getMessage());
    jsonResponse(false, 'Unable to search inventory items.', null, 500);
}
