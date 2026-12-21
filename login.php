<?php
/**
 * Login Page & Authentication Form Handler
 * Owner: Member 1 (Bilisummaa Ahmed)
 */

require_once __DIR__ . '/includes/auth.php';

startAppSession();
sendNoCacheHeaders();

$existingUser = currentUser();
if ($existingUser !== null) {
    header('Location: ' . appUrl(dashboardPathForRole($existingUser['role'])));
    exit;
}

$errorMessage = '';
$infoMessage = '';
$usernameValue = '';

if (isset($_GET['logged_out']) && $_GET['logged_out'] === '1') {
    $infoMessage = 'You have been logged out safely.';
} elseif (isset($_GET['error']) && $_GET['error'] === 'inactive') {
    $errorMessage = 'Your account is inactive. Please contact the Store Manager.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireValidCsrf($_POST, false);

    $usernameValue = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    try {
        $pdo = getDbConnection();
        $result = authenticateUser($pdo, $usernameValue, $password);

        if ($result['ok']) {
            header('Location: ' . appUrl(dashboardPathForRole($result['user']['role'])));
            exit;
        }

        $errorMessage = $result['message'];
    } catch (Throwable $e) {
        error_log('Login page error: ' . $e->getMessage());
        $errorMessage = 'Unable to sign in right now. Please check that the database is running.';
    }
}

$csrfToken = getCsrfToken();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — JIT Supermarket</title>
    <link rel="stylesheet" href="<?= h(appUrl('assets/css/style.css')) ?>">
</head>
<body class="auth-page">
    <main class="auth-card">
        <div class="auth-brand">
            <img src="<?= h(appUrl('assets/images/logo.svg')) ?>" alt="JIT Supermarket Logo" class="auth-logo">
            <h1>JIT Supermarket</h1>
            <p class="text-muted">Inventory &amp; Sales Management System</p>
        </div>

        <?php if ($errorMessage !== ''): ?>
            <div class="alert alert-error" role="alert"><?= h($errorMessage) ?></div>
        <?php endif; ?>

        <?php if ($infoMessage !== ''): ?>
            <div class="alert alert-success" role="status"><?= h($infoMessage) ?></div>
        <?php endif; ?>

        <form method="POST" action="<?= h(appUrl('login.php')) ?>" class="stack-form" id="loginForm" novalidate>
            <input type="hidden" name="csrf_token" value="<?= h($csrfToken) ?>">

            <div class="form-group">
                <label for="username">Username</label>
                <input
                    type="text"
                    id="username"
                    name="username"
                    value="<?= h($usernameValue) ?>"
                    placeholder="Enter your username"
                    autocomplete="username"
                    required
                    autofocus
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    autocomplete="current-password"
                    required
                >
            </div>

            <button type="submit" class="btn btn-primary btn-block">Sign In</button>
        </form>

        <div class="auth-hint">
            <p><strong>Authorized Staff Only</strong> (Storekeeper &amp; Store Manager)</p>
            <p class="text-muted">Default seeded accounts: <code>storekeeper</code> / <code>storekeeper123</code> or <code>manager</code> / <code>manager123</code></p>
        </div>
    </main>
</body>
</html>
