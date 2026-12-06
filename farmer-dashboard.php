
<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';

require_role('Farmer');

$countStmt = $pdo->prepare(
    'SELECT COUNT(*) FROM soil_analyses WHERE user_id = ?'
);
$countStmt->execute([$_SESSION['user_id']]);
$totalAnalyses = (int)$countStmt->fetchColumn();

$recentStmt = $pdo->prepare(
    'SELECT sa.analysis_date, st.name AS soil_type,
            sa.ph_level, u.full_name
     FROM soil_analyses sa
     LEFT JOIN soil_types st ON st.id = sa.soil_type_id
     LEFT JOIN users u ON u.id = sa.user_id
     WHERE sa.user_id = ?
     ORDER BY sa.analysis_date DESC
     LIMIT 5'
);
$recentStmt->execute([$_SESSION['user_id']]);
$recent = $recentStmt->fetchAll();

$totalCrops = (int)$pdo->query(
    'SELECT COUNT(*) FROM crops WHERE is_active = 1'
)->fetchColumn();

$totalTrees = (int)$pdo->query(
    'SELECT COUNT(*) FROM trees WHERE is_active = 1'
)->fetchColumn();

$pageTitle = 'Farmer Dashboard';
$activePage = 'dashboard';

require __DIR__ . '/includes/header.php';
?>

<div class="welcome-panel">
    <div>
        <span class="eyebrow light">FARMER WORKSPACE</span>
        <h2>Good day, <?= e(current_user_name()) ?>!</h2>
        <p>Review your soil records and explore recommendations for your farm.</p>
    </div>
    <div class="welcome-icon">🌾</div>
</div>

<div class="section-heading">
    <div>
        <h2>Your Farm Overview</h2>
        <p class="muted">A quick summary of your farm records.</p>
    </div>
</div>

<div class="stats-grid">
    <article class="stat-card">
        <div class="stat-icon green">◉</div>
        <p>Total Soil Analyses</p>
        <strong><?= $totalAnalyses ?></strong>
        <small>Your saved soil records</small>
    </article>

    <article class="stat-card">
        <div class="stat-icon gold">❀</div>
        <p>Available Crops</p>
        <strong><?= $totalCrops ?></strong>
        <small>Active crop profiles</small>
    </article>

    <article class="stat-card">
        <div class="stat-icon blue">♧</div>
        <p>Available Trees</p>
        <strong><?= $totalTrees ?></strong>
        <small>Active tree profiles</small>
    </article>
</div>

<div class="content-grid">

    <article class="panel">
        <div class="panel-heading">
            <div>
                <h2>Recent Soil Analyses</h2>
                <p class="muted">Your latest saved soil records.</p>
            </div>
            <a href="/soil-farm-main/modules/history.php" class="text-link">
                View history →
            </a>
        </div>

        <?php if (!$recent): ?>
            <div class="empty-state">
                <div>🌱</div>
                <strong>No soil records yet</strong>
                <p>Start by adding your soil information.</p>
                <a class="btn btn-primary"
                   href="/soil-farm-main/modules/soil-input.php">
                    Add soil data
                </a>
            </div>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Soil Type</th>
                            <th>pH Level</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent as $row): ?>
                            <tr>
                                <td><?= e($row['analysis_date']) ?></td>
                                <td><?= e($row['soil_type'] ?? '—') ?></td>
                                <td><?= e((string)$row['ph_level']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </article>

    <article class="panel quick-panel">
        <h2>Quick Actions</h2>
        <p class="muted">Go directly to your farm activities.</p>

        <a class="quick-action"
           href="/soil-farm-main/modules/soil-input.php">
            <span>＋</span>
            <div>
                <strong>Enter Soil Data</strong>
                <small>Record your soil characteristics</small>
            </div>
            <b>→</b>
        </a>

        <a class="quick-action"
           href="/soil-farm-main/modules/recommendation.php">
            <span>❀</span>
            <div>
                <strong>View Recommendations</strong>
                <small>Check crop and tree suitability</small>
            </div>
            <b>→</b>
        </a>

        <a class="quick-action"
           href="/soil-farm-main/modules/decision-support.php">
            <span>⌁</span>
            <div>
                <strong>Decision Support</strong>
                <small>Explore farm decision guidance</small>
            </div>
            <b>→</b>
        </a>

        <a class="quick-action"
           href="/soil-farm-main/modules/reports.php">
            <span>▤</span>
            <div>
                <strong>Reports</strong>
                <small>Review your farm reports</small>
            </div>
            <b>→</b>
        </a>
    </article>

</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
