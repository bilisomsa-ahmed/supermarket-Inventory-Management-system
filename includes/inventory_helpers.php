<?php

function fetchInventoryItems(PDO $pdo, string $search = '', int $categoryId = 0): array
{
    $sql = 'SELECT i.item_id, i.item_name, i.category_id, c.category_name,
                   i.price, i.quantity, i.low_stock_threshold, i.created_at, i.updated_at
            FROM items i
            INNER JOIN categories c ON c.category_id = i.category_id
            WHERE 1 = 1';
    $params = [];

    $trimmedSearch = trim($search);
    if ($trimmedSearch !== '') {
        $sql .= ' AND i.item_name LIKE :search';
        $params[':search'] = '%' . $trimmedSearch . '%';
    }

    if ($categoryId > 0) {
        $sql .= ' AND i.category_id = :category_id';
        $params[':category_id'] = $categoryId;
    }

    $sql .= ' ORDER BY i.item_name ASC';

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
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

function validateItemInput(PDO $pdo, array $input): array
{
    $errors = [];

    $itemName = trim((string) ($input['item_name'] ?? ''));
    $categoryIdRaw = $input['category_id'] ?? '';
    $priceRaw = $input['price'] ?? '';
    $quantityRaw = $input['quantity'] ?? '';
    $thresholdRaw = $input['low_stock_threshold'] ?? '';

    if ($itemName === '') {
        $errors['item_name'] = 'Item name is required.';
    } elseif (strlen($itemName) > 150) {
        $errors['item_name'] = 'Item name must be 150 characters or fewer.';
    }

    $categoryId = filter_var($categoryIdRaw, FILTER_VALIDATE_INT);
    if ($categoryId === false || $categoryId <= 0) {
        $errors['category_id'] = 'Please select a valid category.';
    } else {
        $catStmt = $pdo->prepare('SELECT category_id FROM categories WHERE category_id = :id LIMIT 1');
        $catStmt->execute([':id' => $categoryId]);
        if (!$catStmt->fetch()) {
            $errors['category_id'] = 'Selected category does not exist.';
        }
    }

    if ($priceRaw === '' || !is_numeric($priceRaw)) {
        $errors['price'] = 'Price must be a valid number.';
    } else {
        $price = round((float) $priceRaw, 2);
        if ($price < 0) {
            $errors['price'] = 'Price cannot be negative.';
        }
    }

    $quantity = filter_var($quantityRaw, FILTER_VALIDATE_INT);
    if ($quantity === false || $quantity < 0) {
        $errors['quantity'] = 'Quantity must be a whole number (0 or greater).';
    }

    if ($thresholdRaw === '' || $thresholdRaw === null) {
        $threshold = 10;
    } else {
        $threshold = filter_var($thresholdRaw, FILTER_VALIDATE_INT);
        if ($threshold === false || $threshold < 0) {
            $errors['low_stock_threshold'] = 'Low-stock threshold must be a whole number (0 or greater).';
        }
    }

    return [
        'errors' => $errors,
        'clean'  => [
            'item_name'           => $itemName,
            'category_id'         => (int) ($categoryId ?: 0),
            'price'               => isset($price) ? number_format($price, 2, '.', '') : '0.00',
            'quantity'            => (int) ($quantity !== false ? $quantity : 0),
            'low_stock_threshold' => (int) ($threshold !== false ? $threshold : 10),
        ],
    ];
}
