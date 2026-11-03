<?php
require_once __DIR__ . '/../config/database.php'; require_once __DIR__ . '/../includes/auth.php'; require_login();
$count=(int)$pdo->query('SELECT COUNT(*) FROM soil_analyses')->fetchColumn();
$pageTitle='Reports'; $activePage='reports'; require __DIR__ . '/../includes/header.php'; ?>
<div class="panel"><div class="panel-heading"><div><h2>System Reports</h2><p class="muted">Summary of available records.</p></div><span class="pill">Foundation</span></div>
<div class="report-summary"><div><small>Total soil analyses recorded</small><strong><?= $count ?></strong></div></div>
<p class="muted">Printable reports, charts, date filters, and recommendation summaries will be implemented in <code>feature/reporting</code>.</p></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
