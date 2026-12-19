<?php

require_once __DIR__ . '/../../includes/auth.php';

requireHttpMethod('POST');
requireRole('storekeeper', true);

$input = getRequestData();
requireValidCsrf($input, true);

$itemId = filter_var($input['item_id'] ?? '', FILTER_VALIDATE_INT);
if ($itemId === false || $itemId <= 0) {
    jsonResponse(false, 'A valid item ID is required.', null, 422);
}

try {
    $pdo = getDbConnection();

    $existsStmt = $pdo->prepare('SELECT item_id FROM items WHERE item_id = :id LIMIT 1');
    $existsStmt->execute([':id' => $itemId]);
    if (!$existsStmt->fetch()) {
        jsonResponse(false, 'The selected item was not found.', null, 404);
    }

    $validation = validateItemInput($pdo, $input);
    if (!empty($validation['errors'])) {
        jsonResponse(false, 'Please fix the highlighted item fields.', ['errors' => $validation['errors']], 422);
    }

    $clean = $validation['clean'];

    $dupStmt = $pdo->prepare(
        'SELECT item_id FROM items WHERE LOWER(item_name) = LOWER(:item_name) AND item_id <> :item_id LIMIT 1'
    );
    $dupStmt->execute([
        ':item_name' => $clean['item_name'],
        ':item_id'   => $itemId,
    ]);
    if ($dupStmt->fetch()) {
        jsonResponse(false, 'Another item with this name already exists.', [
            'errors' => ['item_name' => 'Duplicate item name is not allowed.'],
        ], 409);
    }

    $updateStmt = $pdo->prepare(
        'UPDATE items
         SET item_name = :item_name,
             category_id = :category_id,
             price = :price,
             quantity = :quantity,
             low_stock_threshold = :low_stock_threshold
         WHERE item_id = :item_id'
    );
    $updateStmt->execute([
        ':item_name'           => $clean['item_name'],
        ':category_id'         => $clean['category_id'],
        ':price'               => $clean['price'],
        ':quantity'            => $clean['quantity'],
        ':low_stock_threshold' => $clean['low_stock_threshold'],
        ':item_id'             => $itemId,
    ]);

    jsonResponse(true, 'Item updated successfully.', ['item_id' => (int) $itemId], 200);
} catch (Throwable $e) {
    error_log('Update item error: ' . $e->getMessage());
    jsonResponse(false, 'Unable to update item right now.', null, 500);
}
