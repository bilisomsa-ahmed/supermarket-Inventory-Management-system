<?php

function fetchLowStockItems(PDO $pdo): array
{
    $sql = 'SELECT i.item_id, i.item_name, i.category_id, c.category_name,
                   i.price, i.quantity, i.low_stock_threshold, i.updated_at
            FROM items i
            INNER JOIN categories c ON c.category_id = i.category_id
            WHERE i.quantity <= i.low_stock_threshold
            ORDER BY i.quantity ASC, i.item_name ASC';

    $stmt = $pdo->query($sql);
    $rows = $stmt->fetchAll();

    foreach ($rows as &$row) {
        $status = getStockStatus((int) $row['quantity'], (int) $row['low_stock_threshold']);
        $row['item_id'] = (int) $row['item_id'];
        $row['category_id'] = (int) $row['category_id'];
        $row['price'] = number_format((float) $row['price'], 2, '.', '');
        $row['quantity'] = (int) $row['quantity'];
        $row['low_stock_threshold'] = (int) $row['low_stock_threshold'];
        $row['stock_status'] = $status['key'];
        $row['stock_status_label'] = $status['label'];
    }
    unset($row);

    return $rows;
}
