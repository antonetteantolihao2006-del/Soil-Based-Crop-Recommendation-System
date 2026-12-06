
<?php
require_once __DIR__ . '/auth.php';

$pageTitle = $pageTitle ?? 'Farm Decision Support';
$activePage = $activePage ?? '';
$isAdmin = current_user_role() === 'Admin';

$baseUrl = '/Soil-Based-Crop-Recommendation-System';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> | Soil-Based Farm System</title>
    <link rel="stylesheet" href="<?= $baseUrl ?>/assets/css/style.css">
</head>
<body>
<div class="app-shell">

    <aside class="sidebar">

        <div class="brand">
            <div class="brand-mark">🌱</div>
            <div>
                <strong>AgriSoil</strong>
                <small>Farm Decision Support</small>
            </div>
        </div>

        <div class="nav-label">MAIN MENU</div>

        <nav class="nav-links">

            <?php if ($isAdmin): ?>

                <a class="<?= $activePage === 'dashboard' ? 'active' : '' ?>"
                   href="<?= $baseUrl ?>/admin-dashboard.php">
                    ▦ <span>Dashboard</span>
                </a>

                <div class="nav-label nav-spaced">ADMINISTRATION</div>

                <a href="<?= $baseUrl ?>/modules/admin-management.php#plants">
                    🌿 <span>Plant Management</span>
                </a>

                <a href="<?= $baseUrl ?>/modules/admin-management.php#sources">
                    📚 <span>Research Sources</span>
                </a>

                <a href="<?= $baseUrl ?>/modules/admin-management.php#criteria">
                    🧪 <span>Plant Soil Criteria</span>
                </a>

                <a class="<?= $activePage === 'users' ? 'active' : '' ?>"
                   href="<?= $baseUrl ?>/modules/user-management.php">
                    👥 <span>User Management</span>
                </a>

            <?php else: ?>

                <a class="<?= $activePage === 'dashboard' ? 'active' : '' ?>"
                   href="<?= $baseUrl ?>/dashboard.php">
                    ▦ <span>Dashboard</span>
                </a>

                <a class="<?= $activePage === 'soil-input' ? 'active' : '' ?>"
                   href="<?= $baseUrl ?>/modules/soil-input.php">
                    ＋ <span>Soil Data Input</span>
                </a>

                <a class="<?= $activePage === 'soil-analysis' ? 'active' : '' ?>"
                   href="<?= $baseUrl ?>/modules/soil-analysis.php">
                    ◉ <span>Soil Analysis</span>
                </a>

                <a class="<?= $activePage === 'recommendation' ? 'active' : '' ?>"
                   href="<?= $baseUrl ?>/modules/recommendation.php">
                    ❀ <span>Crop & Tree Recommendation</span>
                </a>

                <a class="<?= $activePage === 'decision-support' ? 'active' : '' ?>"
                   href="<?= $baseUrl ?>/modules/decision-support.php">
                    ⌁ <span>Decision Support</span>
                </a>

                <div class="nav-label nav-spaced">RECORDS</div>

                <a href="<?= $baseUrl ?>/modules/reports.php">
                    ▤ <span>Reports</span>
                </a>

                <a href="<?= $baseUrl ?>/modules/history.php">
                    ◷ <span>Analysis History</span>
                </a>

            <?php endif; ?>

        </nav>

        <div class="sidebar-bottom">

            <div class="user-mini">
                <div class="avatar">
                    <?= e(strtoupper(substr(current_user_name(), 0, 1))) ?>
                </div>

                <div>
                    <strong><?= e(current_user_name()) ?></strong>
                    <small><?= e(current_user_role()) ?></small>
                </div>
            </div>

            <a class="logout-link" href="<?= $baseUrl ?>/logout.php">
                Log out
            </a>

        </div>

    </aside>

    <main class="main-area">

        <header class="topbar">
            <div>
                <span class="eyebrow">SOIL-BASED CROP RECOMMENDATION</span>
                <h1><?= e($pageTitle) ?></h1>
            </div>

            <div class="topbar-date">
                <?= date('F j, Y') ?>
            </div>
        </header>

        <section class="page-content">
