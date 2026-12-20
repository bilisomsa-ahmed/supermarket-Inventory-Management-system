<?php
/**
 * Logout Handler
 * Owner: Member 1 (Bilisummaa Ahmed)
 */

require_once __DIR__ . '/includes/auth.php';

startAppSession();
sendNoCacheHeaders();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireValidCsrf($_POST, false);
    logoutUser();
    header('Location: ' . appUrl('login.php?logged_out=1'));
    exit;
}

// If visited directly via GET while logged in, redirect to dashboard safely.
$user = currentUser();
if ($user !== null) {
    header('Location: ' . appUrl(dashboardPathForRole($user['role'])));
    exit;
}

header('Location: ' . appUrl('login.php'));
exit;
