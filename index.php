<?php


require_once __DIR__ . '/includes/auth.php';

startAppSession();
sendNoCacheHeaders();

$user = currentUser();
if ($user !== null) {
    header('Location: ' . appUrl(dashboardPathForRole($user['role'])));
    exit;
}

header('Location: ' . appUrl('login.php'));
exit;
