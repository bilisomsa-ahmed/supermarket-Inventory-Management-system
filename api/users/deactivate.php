<?php
require_once __DIR__ . '/../../includes/auth.php';

$user = requireRole('manager');

// Get the shared database connection
$pdo = getDbConnection();

// Continue with POST, CSRF and user ID validation.
// Start session if it hasn't already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect back to user management with an error
function showError($message)
{
    $_SESSION['error'] = $message;

    header("Location: ../../pages/manager/users.php");
    exit;
}

// Accept POST requests only
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    showError("Invalid request!");
}

// Check whether the user is logged in as a manager
if (
    empty($_SESSION['user_id']) ||
    ($_SESSION['role'] ?? '') !== 'manager'
) {
    http_response_code(403);
    showError("Access denied! Only managers can deactivate users.");
}

// Validate CSRF token
if (
    empty($_POST['csrf_token']) ||
    empty($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
) {
    showError("Invalid security token. Please try again.");
}

// Get user ID
$userId = filter_input(INPUT_POST, 'user_id', FILTER_VALIDATE_INT);

if (!$userId || $userId <= 0) {
    showError("Invalid user ID!");
}

// Prevent manager from deactivating their own account
if ($userId == $_SESSION['user_id']) {
    showError("You cannot deactivate your own account!");
}

// Connect to database
require_once __DIR__ . "/../../config/database.php";

try {

    // Deactivate user instead of deleting
    $sql = "UPDATE users
            SET status = 'inactive'
            WHERE user_id = :user_id
            AND status = 'active'";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':user_id' => $userId
    ]);

    // Check whether a user was actually updated
    if ($stmt->rowCount() > 0) {

        $_SESSION['success'] = "User deactivated successfully!";

    } else {

        $_SESSION['error'] = "User not found or already inactive!";

    }

} catch (PDOException $e) {

    error_log($e->getMessage());

    $_SESSION['error'] = "Something went wrong. Please try again.";

}

// Return to user management
header("Location: ../../pages/manager/users.php");
exit;

?>