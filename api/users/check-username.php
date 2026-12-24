<?php
require_once __DIR__ . '/../../includes/auth.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

// Only managers can check usernames.
if (empty($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'manager') {
    http_response_code(403);
    echo json_encode(['error' => 'Manager access required.']);
    exit;
}

$username = trim($_POST['username'] ?? '');

// Match the rules used when creating an account.
if (!preg_match('/^[a-zA-Z0-9_]{4,50}$/', $username)) {
    http_response_code(400);
    echo json_encode(['error' => 'Use 4–50 letters, numbers, or underscores.']);
    exit;
}

try {
    $pdo = getDbConnection();

    $stmt = $pdo->prepare(
        'SELECT 1 FROM users WHERE username = :username LIMIT 1'
    );
    $stmt->execute(['username' => $username]);

    $available = $stmt->fetchColumn() === false;

    echo json_encode([
        'available' => $available,
        'message' => $available
            ? 'Username is available'
            : 'Username already exists'
    ]);
} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Could not check the username.']);
}