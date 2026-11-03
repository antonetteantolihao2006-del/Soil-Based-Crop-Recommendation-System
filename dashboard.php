<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_login();

$totalAnalyses = (int)$pdo->query('SELECT COUNT(*) FROM soil_analyses')->fetchColumn();
$totalCrops = (int)$pdo->query('SELECT COUNT(*) FROM crops')->fetchColumn();
$totalTrees = (int)$pdo->query('SELECT COUNT(*) FROM trees')->fetchColumn();
$recent = $pdo->query(
    'SELECT sa.analysis_date, st.name AS soil_type, sa.ph_level, u.full_name
     FROM soil_analyses sa
     LEFT JOIN users u ON u.id = sa.user_id
     LEFT JOIN soil_types st ON st.id = sa.soil_type_id
     ORDER BY sa.analysis_date DESC LIMIT 5'
)->fetchAll();

$pageTitle = 'Dashboard'; $activePage = 'dashboard';
require __DIR__ . '/includes/header.php';
?>
<div class="welcome-panel">
    <div><span class="eyebrow light">FARM WORKSPACE</span><h2>Good day, <?= e(current_user_name()) ?>!</h2><p>Review soil records and manage your farm decision activities in one place.</p></div>
    <div class="welcome-icon">🌾</div>
</div>
<div class="section-heading"><div><h2>System overview</h2><p class="muted">A quick summary of the records in your system.</p></div></div>
<div class="stats-grid">
    <article class="stat-card"><div class="stat-icon green">◉</div><p>Total soil analyses</p><strong><?= $totalAnalyses ?></strong><small>Saved soil records</small></article>
    <article class="stat-card"><div class="stat-icon gold">❀</div><p>Crop records</p><strong><?= $totalCrops ?></strong><small>Managed crop profiles</small></article>
    <article class="stat-card"><div class="stat-icon blue">♧</div><p>Tree records</p><strong><?= $totalTrees ?></strong><small>Managed tree profiles</small></article>
</div>
<div class="content-grid">
    <article class="panel">
        <div class="panel-heading"><div><h2>Recent soil analyses</h2><p class="muted">Latest saved soil records</p></div><a href="modules/history.php" class="text-link">View history →</a></div>
        <?php if (!$recent): ?><div class="empty-state"><div>🌱</div><strong>No soil records yet</strong><p>Start by adding soil information.</p><a class="btn btn-primary" href="modules/soil-input.php">Add soil data</a></div>
        <?php else: ?><div class="table-wrap"><table><thead><tr><th>Date</th><th>Submitted by</th><th>Soil type</th><th>pH level</th></tr></thead><tbody>
        <?php foreach ($recent as $row): ?><tr><td><?= e($row['analysis_date']) ?></td><td><?= e($row['full_name'] ?? '—') ?></td><td><?= e($row['soil_type'] ?? '—') ?></td><td><?= e((string)$row['ph_level']) ?></td></tr><?php endforeach; ?>
        </tbody></table></div><?php endif; ?>
    </article>
    <article class="panel quick-panel"><h2>Quick actions</h2><p class="muted">Go directly to a common task.</p>
        <a class="quick-action" href="modules/soil-input.php"><span>＋</span><div><strong>Enter soil data</strong><small>Record soil characteristics</small></div><b>→</b></a>
        <a class="quick-action" href="modules/recommendation.php"><span>❀</span><div><strong>View recommendations</strong><small>Check crop and tree suitability</small></div><b>→</b></a>
        <a class="quick-action" href="modules/reports.php"><span>▤</span><div><strong>Open reports</strong><small>Review system reports</small></div><b>→</b></a>
    </article>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
