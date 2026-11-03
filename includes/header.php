<?php
require_once __DIR__ . '/auth.php';
$pageTitle = $pageTitle ?? 'Farm Decision Support';
$activePage = $activePage ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> | Soil-Based Farm System</title>
    <link rel="stylesheet" href="/soil-farm-main/assets/css/style.css">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <div class="brand">
            <div class="brand-mark">🌱</div>
            <div><strong>AgriSoil</strong><small>Farm Decision Support</small></div>
        </div>
        <div class="nav-label">MAIN MENU</div>
        <nav class="nav-links">
            <a href="/soil-farm-main/dashboard.php">▦ <span>Dashboard</span></a>

            <a href="/soil-farm-main/modules/soil-input.php">＋ <span>Soil Data Input</span></a>

            <a href="/soil-farm-main/modules/soil-analysis.php">◉ <span>Soil Analysis</span></a>

            <a href="/soil-farm-main/modules/recommendation.php">❀ <span>Crop & Tree Recommendation</span></a>

            <a href="/soil-farm-main/modules/decision-support.php">⌁ <span>Decision Support</span></a>

            <div class="nav-label nav-spaced">RECORDS</div>

            <a href="/soil-farm-main/modules/reports.php">▤ <span>Reports</span></a>

            <a href="/soil-farm-main/modules/history.php">◷ <span>Analysis History</span></a>

            <?php if (current_user_role() === 'Admin'): ?>
                <div class="nav-label nav-spaced">ADMINISTRATION</div>
                <a href="/soil-farm-main/modules/admin-management.php">⚙ <span>Admin Management</span></a>
            <?php endif; ?>
        </nav>
        <div class="sidebar-bottom">
            <div class="user-mini">
                <div class="avatar"><?= e(strtoupper(substr(current_user_name(), 0, 1))) ?></div>
                <div><strong><?= e(current_user_name()) ?></strong><small><?= e(current_user_role()) ?></small></div>
            </div>
            <a class="logout-link" href="/soil-farm-main/logout.php">
        </div>
    </aside>
    <main class="main-area">
        <header class="topbar">
            <div><span class="eyebrow">SOIL-BASED CROP RECOMMENDATION</span><h1><?= e($pageTitle) ?></h1></div>
            <div class="topbar-date"><?= date('F j, Y') ?></div>
        </header>
        <section class="page-content">
