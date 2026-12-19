<?php

require_once __DIR__ . '/../../includes/auth.php';

requireHttpMethod('POST');
requireRole('storekeeper', true);

$input = getRequestData();
requireValidCsrf($input, true);

try {
    $pdo = getDbConnection();
    $validation = validateItemInput($pdo, $input);

    if (!empty($validation['errors'])) {
        jsonResponse(false, 'Please fix the highlighted item fields.', ['errors' => $validation['errors']], 422);
    }

    $clean = $validation['clean'];

    $dupStmt = $pdo->prepare('SELECT item_id FROM items WHERE LOWER(item_name) = LOWER(:item_name) LIMIT 1');
    $dupStmt->execute([':item_name' => $clean['item_name']]);
    if ($dupStmt->fetch()) {
        jsonResponse(false, 'An item with this name already exists in inventory.', [
            'errors' => ['item_name' => 'Duplicate item name is not allowed.'],
        ], 409);
    }

    $insertStmt = $pdo->prepare(
        'INSERT INTO items (item_name, category_id, price, quantity, low_stock_threshold)
         VALUES (:item_name, :category_id, :price, :quantity, :low_stock_threshold)'
    );
    $insertStmt->execute([
        ':item_name'           => $clean['item_name'],
        ':category_id'         => $clean['category_id'],
        ':price'               => $clean['price'],
        ':quantity'            => $clean['quantity'],
        ':low_stock_threshold' => $clean['low_stock_threshold'],
    ]);

    $newItemId = (int) $pdo->lastInsertId();
    $itemStmt = $pdo->prepare(
        'SELECT i.item_id, i.item_name, i.category_id, c.category_name,
                i.price, i.quantity, i.low_stock_threshold
         FROM items i
         INNER JOIN categories c ON c.category_id = i.category_id
         WHERE i.item_id = :id'
    );
    $itemStmt->execute([':id' => $newItemId]);
    $createdItem = $itemStmt->fetch();

    jsonResponse(true, 'Item registered successfully.', ['item' => $createdItem], 201);
} catch (Throwable $e) {
    error_log('Create item error: ' . $e->getMessage());
    jsonResponse(false, 'Unable to register item right now.', null, 500);
}
