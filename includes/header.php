<?php


$pageTitle = $pageTitle ?? 'JIT Supermarket';
$activeNav = $activeNav ?? 'dashboard';
$user = $user ?? ['role' => '', 'full_name' => '', 'username' => ''];
$csrfToken = getCsrfToken();
$baseUrl = getBaseUrl();


$navLowStockCount = 0;
if (($user['role'] ?? '') === 'storekeeper') {
    try {
        $pdoForNav = getDbConnection();
        $stmtNav = $pdoForNav->query('SELECT COUNT(*) FROM items WHERE quantity <= low_stock_threshold');
        $navLowStockCount = (int) $stmtNav->fetchColumn();
    } catch (Throwable $e) {
        $navLowStockCount = 0;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="app-base" content="<?= h($baseUrl) ?>">
    <meta name="csrf-token" content="<?= h($csrfToken) ?>">
    <title><?= h($pageTitle) ?> — JIT Supermarket</title>
    <link rel="stylesheet" href="<?= h(appUrl('assets/css/style.css')) ?>">
    <?php if (!empty($pageStyles) && is_array($pageStyles)): ?>
        <?php foreach ($pageStyles as $stylePath): ?>
            <link rel="stylesheet" href="<?= h(appUrl($stylePath)) ?>">
        <?php endforeach; ?>
    <?php endif; ?>
</head>
<body class="app-shell">
    <aside class="sidebar" id="appSidebar">
        <div class="sidebar-brand">
            <img src="<?= h(appUrl('assets/images/logo.svg')) ?>" alt="JIT Supermarket Logo" class="brand-logo">
            <div>
                <div class="brand-title">JIT Supermarket</div>
                <div class="brand-subtitle">Inventory &amp; Sales</div>
            </div>
        </div>

        <nav class="sidebar-nav" aria-label="Main navigation">
            <?php if ($user['role'] === 'storekeeper'): ?>
                <a href="<?= h(appUrl('pages/storekeeper/dashboard.php')) ?>"
                   class="nav-link <?= $activeNav === 'dashboard' ? 'is-active' : '' ?>">
                    <span>Dashboard</span>
                </a>
                <a href="<?= h(appUrl('pages/storekeeper/inventory.php')) ?>"
                   class="nav-link <?= $activeNav === 'inventory' ? 'is-active' : '' ?>">
                    <span>Inventory</span>
                </a>
                <a href="<?= h(appUrl('pages/storekeeper/sales.php')) ?>"
                   class="nav-link <?= $activeNav === 'sales' ? 'is-active' : '' ?>">
                    <span>Record Sale</span>
                </a>
                <a href="<?= h(appUrl('pages/storekeeper/low-stock.php')) ?>"
                   class="nav-link <?= $activeNav === 'low_stock' ? 'is-active' : '' ?>">
                    <span>Low-Stock Alerts</span>
                    <span class="nav-badge <?= $navLowStockCount > 0 ? 'has-alerts' : '' ?>" id="navLowStockBadge">
                        <?= $navLowStockCount ?>
                    </span>
                </a>
            <?php elseif ($user['role'] === 'manager'): ?>
                <a href="<?= h(appUrl('pages/manager/dashboard.php')) ?>"
                   class="nav-link <?= $activeNav === 'dashboard' ? 'is-active' : '' ?>">
                    <span>Dashboard</span>
                </a>
                <a href="<?= h(appUrl('pages/manager/inventory.php')) ?>"
                   class="nav-link <?= $activeNav === 'inventory' ? 'is-active' : '' ?>">
                    <span>View Inventory</span>
                </a>
                <a href="<?= h(appUrl('pages/manager/reports.php')) ?>"
                   class="nav-link <?= $activeNav === 'reports' ? 'is-active' : '' ?>">
                    <span>Sales &amp; Stock Reports</span>
                </a>
                <a href="<?= h(appUrl('pages/manager/users.php')) ?>"
                   class="nav-link <?= $activeNav === 'users' ? 'is-active' : '' ?>">
                    <span>User Management</span>
                </a>
            <?php endif; ?>
        </nav>

        <div class="sidebar-footer">
            <div class="user-card">
                <div class="user-name"><?= h($user['full_name']) ?></div>
                <div class="user-role badge <?= $user['role'] === 'manager' ? 'badge-primary' : 'badge-info' ?>">
                    <?= h($user['role'] === 'manager' ? 'Store Manager' : 'Storekeeper') ?>
                </div>
            </div>
            <form method="POST" action="<?= h(appUrl('logout.php')) ?>" class="logout-form">
                <input type="hidden" name="csrf_token" value="<?= h($csrfToken) ?>">
                <button type="submit" class="btn btn-outline btn-block">Log Out</button>
            </form>
        </div>
    </aside>

    <div class="main-wrapper">
        <header class="topbar">
            <div class="topbar-left">
                <button type="button" class="btn btn-outline btn-sm mobile-menu-btn" id="sidebarToggle" aria-label="Toggle navigation">
                    Menu
                </button>
                <h1 class="page-heading"><?= h($pageTitle) ?></h1>
            </div>
            <div class="topbar-right">
                <span class="topbar-user">Signed in as <strong><?= h($user['username']) ?></strong></span>
            </div>
        </header>

        <main class="main-content">
