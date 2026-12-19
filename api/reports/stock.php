<?php

require_once __DIR__ . '/../../includes/auth.php';

requireHttpMethod('GET');
requireRole('manager', true);

try {
    $pdo = getDbConnection();
    $items = fetchInventoryItems($pdo);

    $totalUnits = 0;
    $lowStockCount = 0;
    $outOfStockCount = 0;
    $totalInventoryValue = 0.00;

    foreach ($items as &$item) {
        $qty = (int) $item['quantity'];
        $price = (float) $item['price'];
        $stockValue = round($qty * $price, 2);

        $item['stock_value'] = number_format($stockValue, 2, '.', '');
        $totalUnits += $qty;
        $totalInventoryValue = round($totalInventoryValue + $stockValue, 2);

        if ($item['stock_status'] === 'out_of_stock') {
            $outOfStockCount++;
            $lowStockCount++;
        } elseif ($item['stock_status'] === 'low_stock') {
            $lowStockCount++;
        }
    }
    unset($item);

    jsonResponse(
        true,
        count($items) > 0 ? 'Stock report generated.' : 'No inventory items found.',
        [
            'generated_at' => date('Y-m-d H:i:s'),
            'summary'      => [
                'total_items'           => count($items),
                'total_units'           => $totalUnits,
                'low_stock_count'       => $lowStockCount,
                'out_of_stock_count'    => $outOfStockCount,
                'total_inventory_value' => number_format($totalInventoryValue, 2, '.', ''),
            ],
            'items'        => $items,
        ],
        200
    );
} catch (Throwable $e) {
    error_log('Stock report error: ' . $e->getMessage());
    jsonResponse(false, 'Unable to generate stock report right now.', null, 500);
}
