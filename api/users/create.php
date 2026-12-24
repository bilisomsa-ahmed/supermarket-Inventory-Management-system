<?php
require_once __DIR__ . '/../../includes/auth.php';

$user = requireRole('manager');
$pdo = getDbConnection();

function showError($message)
{
    $_SESSION['error'] = $message;

    header("Location: ../../pages/manager/users.php");
    exit;
}

// Accept POST requests only
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    showError("Invalid request!");
}

// Validate CSRF token
if (
    empty($_POST['csrf_token']) ||
    empty($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
) {
    showError("Invalid security token. Please try again.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

  // 1. Receive form data
  $fullname = trim($_POST['fullname'] ?? '');
  $username = trim($_POST['username'] ?? '');
  $password = $_POST['password'] ?? '';
  $role = $_POST['role'] ?? '';

  // 2. Check required fields
  if (
    empty($fullname) ||
    empty($username) ||
    empty($password) ||
    empty($role)
  ) {
    showError("All fields are required!");
  }

  // 3. Validate full name
  if (strlen($fullname) < 3 || strlen($fullname) > 100) {
    showError("Full name must be between 3 and 100 characters!");
  }
if (!preg_match("/^[\p{L}\s'-]+$/u", $fullname)) {
    showError("Full name contains invalid characters!");
}

  // 4. Validate username
  if (strlen($username) < 4 || strlen($username) > 50) {
    showError("Username must be between 4 and 50 characters!");
  }

  if (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
    showError("Username can only contain letters, numbers and underscores!");
  }

  // 5. Validate password
  if (strlen($password) < 8) {
    showError("Password must contain at least 8 characters!");
  }

  // 6. Validate role
  if (!in_array($role, ['manager', 'storekeeper'], true)) {
    showError("Invalid user role!");
  }

  // 7. Check whether username already exists
  $check = "SELECT user_id FROM users WHERE username = :username";
  $stmt = $pdo->prepare($check);
  $stmt->execute([':username' => $username]);

  if ($stmt->fetchColumn()) {
    showError("Username already exists!");
  }

  // 8. Hash password
  $hashed_password = password_hash($password, PASSWORD_DEFAULT);

  // 9. Insert user
  $sql = "INSERT INTO users
            (full_name, username, password, role)
            VALUES
            (:fullname, :username, :password, :role)";

  $stmt = $pdo->prepare($sql);

  $stmt->execute([
    ':fullname' => $fullname,
    ':username' => $username,
    ':password' => $hashed_password,
    ':role' => $role
  ]);

  $_SESSION['success'] = "User created successfully!";

  header("Location: ../../pages/manager/users.php");
  exit;

} else {
  showError("Invalid request!");
}

?>