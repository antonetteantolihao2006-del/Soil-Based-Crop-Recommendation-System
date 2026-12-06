<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';

require_role('Admin');

$totalFarmers = (int)$pdo->query(
    "SELECT COUNT(*) FROM users WHERE role = 'Farmer'"
)->fetchColumn();

$totalPlants = (int)$pdo->query(
    "SELECT COUNT(*) FROM plants WHERE is_active = 1"
)->fetchColumn();

$totalSources = (int)$pdo->query(
    "SELECT COUNT(*) FROM research_sources"
)->fetchColumn();

$totalCriteria = (int)$pdo->query(
    "SELECT COUNT(*) FROM plant_criteria"
)->fetchColumn();

$pageTitle = 'Admin Dashboard';
$activePage = 'dashboard';

require __DIR__ . '/includes/header.php';
?>

<div class="welcome-panel">
    <div>
        <span class="eyebrow light">ADMIN WORKSPACE</span>
        <h2>Welcome, <?= e(current_user_name()) ?>!</h2>
        <p>
            Manage plant information, research references,
            soil criteria, and Farmer accounts.
        </p>
    </div>

    <div class="welcome-icon">⚙️</div>
</div>

<div class="section-heading">
    <div>
        <h2>Administration Overview</h2>
        <p class="muted">
            Summary of your system's records and research database.
        </p>
    </div>
</div>

<div class="stats-grid">

    <article class="stat-card">
        <div class="stat-icon green">♙</div>
        <p>Registered Farmers</p>
        <strong><?= $totalFarmers ?></strong>
        <small>Farmer accounts</small>
    </article>

    <article class="stat-card">
        <div class="stat-icon gold">🌱</div>
        <p>Active Plant Profiles</p>
        <strong><?= $totalPlants ?></strong>
        <small>Managed crops and trees</small>
    </article>

    <article class="stat-card">
        <div class="stat-icon blue">▤</div>
        <p>Research Sources</p>
        <strong><?= $totalSources ?></strong>
        <small>Saved research references</small>
    </article>

    <article class="stat-card">
        <div class="stat-icon green">🧪</div>
        <p>Plant Soil Criteria</p>
        <strong><?= $totalCriteria ?></strong>
        <small>Saved soil requirements</small>
    </article>

</div>

<div class="section-heading">
    <div>
        <h2>Management Center</h2>
        <p class="muted">
            Select a section to manage your system.
        </p>
    </div>
</div>

<div class="admin-grid">

    <a class="admin-tile"
       href="/Soil-Based-Crop-Recommendation-System/modules/admin-management.php#plants"
        <strong>🌿 Plant Management</strong>
        <small>Add and manage crop and tree profiles.</small>
    </a>

    <a class="admin-tile"
       href="/Soil-Based-Crop-Recommendation-System/modules/admin-management.php#sources"
        <strong>📚 Research Sources</strong>
        <small>Manage research publications and references.</small>
    </a>

    <a class="admin-tile"
       href="/Soil-Based-Crop-Recommendation-System/modules/admin-management.php#criteria"
        <strong>🧪 Plant Soil Criteria</strong>
        <small>Manage research-based soil requirements.</small>
    </a>

    <a class="admin-tile"
       href="/Soil-Based-Crop-Recommendation-System/modules/user-management.php"
        <strong>👥 User Management</strong>
        <small>View and create Farmer accounts.</small>
    </a>

</div>

<div class="panel">
    <h2>Admin Responsibilities</h2>

    <ul class="feature-list">
        <li>Maintain crop and tree profiles.</li>
        <li>Manage research references.</li>
        <li>Maintain evidence-based plant soil criteria.</li>
        <li>Manage registered Farmer accounts.</li>
        <li>Keep recommendation information updated.</li>
    </ul>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>