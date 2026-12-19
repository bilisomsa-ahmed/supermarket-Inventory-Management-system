<?php
require_once __DIR__ . '/../../includes/auth.php';

requireHttpMethod('GET');
requireRole('manager', true);

$startDateRaw = trim((string) ($_GET['start_date'] ?? ''));
$endDateRaw = trim((string) ($_GET['end_date'] ?? ''));

$startDate = DateTime::createFromFormat('Y-m-d', $startDateRaw);
$endDate = DateTime::createFromFormat('Y-m-d', $endDateRaw);

$isValidStart = $startDate !== false && $startDate->format('Y-m-d') === $startDateRaw;
$isValidEnd = $endDate !== false && $endDate->format('Y-m-d') === $endDateRaw;

if (!$isValidStart || !$isValidEnd) {
    jsonResponse(false, 'Please provide valid start and end dates in YYYY-MM-DD format.', null, 422);
}

if ($startDate > $endDate) {
    jsonResponse(false, 'Start date cannot be after end date.', null, 422);
}

$startDateTime = $startDateRaw . ' 00:00:00';
$endDateTime = $endDateRaw . ' 23:59:59';

try {
    $pdo = getDbConnection();

    $stmt = $pdo->prepare(
        'SELECT s.sale_id, s.sale_date, u.full_name AS cashier_name, u.status AS cashier_status,
                i.item_name, c.category_name,
                si.quantity, si.unit_price, si.line_total
         FROM sales s
         INNER JOIN users u ON u.user_id = s.user_id
         INNER JOIN sale_items si ON si.sale_id = s.sale_id
         INNER JOIN items i ON i.item_id = si.item_id
         INNER JOIN categories c ON c.category_id = i.category_id
         WHERE s.sale_date BETWEEN :start_dt AND :end_dt
         ORDER BY s.sale_date DESC, s.sale_id DESC, si.sale_item_id ASC'
    );
    $stmt->execute([
        ':start_dt' => $startDateTime,
        ':end_dt'   => $endDateTime,
    ]);
    $records = $stmt->fetchAll();

    $summaryStmt = $pdo->prepare(
        'SELECT COUNT(DISTINCT s.sale_id) AS total_transactions,
                COALESCE(SUM(si.quantity), 0) AS total_quantity_sold,
                COALESCE(SUM(si.line_total), 0.00) AS total_revenue
         FROM sales s
         INNER JOIN sale_items si ON si.sale_id = s.sale_id
         WHERE s.sale_date BETWEEN :start_dt AND :end_dt'
    );
    $summaryStmt->execute([
        ':start_dt' => $startDateTime,
        ':end_dt'   => $endDateTime,
    ]);
    $summary = $summaryStmt->fetch();

    foreach ($records as &$row) {
        $row['sale_id'] = (int) $row['sale_id'];
        $row['quantity'] = (int) $row['quantity'];
        $row['unit_price'] = number_format((float) $row['unit_price'], 2, '.', '');
        $row['line_total'] = number_format((float) $row['line_total'], 2, '.', '');
    }
    unset($row);

    jsonResponse(
        true,
        count($records) > 0 ? 'Sales report generated.' : 'No sales records found for the selected date range.',
        [
            'start_date' => $startDateRaw,
            'end_date'   => $endDateRaw,
            'summary'    => [
                'total_transactions'  => (int) ($summary['total_transactions'] ?? 0),
                'total_quantity_sold' => (int) ($summary['total_quantity_sold'] ?? 0),
                'total_revenue'       => number_format((float) ($summary['total_revenue'] ?? 0), 2, '.', ''),
            ],
            'records'    => $records,
        ],
        200
    );
} catch (Throwable $e) {
    error_log('Sales report error: ' . $e->getMessage());
    jsonResponse(false, 'Unable to generate sales report right now.', null, 500);
}
