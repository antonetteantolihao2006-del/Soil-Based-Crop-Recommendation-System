<?php
require_once __DIR__ . '/../config/database.php'; require_once __DIR__ . '/../includes/auth.php'; require_login();
if (current_user_role()==='Admin') {
    $stmt=$pdo->query('SELECT sa.*, st.name AS soil_type, u.full_name FROM soil_analyses sa LEFT JOIN soil_types st ON st.id=sa.soil_type_id LEFT JOIN users u ON u.id=sa.user_id ORDER BY sa.analysis_date DESC');
} else {
    $stmt=$pdo->prepare('SELECT sa.*, st.name AS soil_type, u.full_name FROM soil_analyses sa LEFT JOIN soil_types st ON st.id=sa.soil_type_id LEFT JOIN users u ON u.id=sa.user_id WHERE sa.user_id=? ORDER BY sa.analysis_date DESC');
    $stmt->execute([$_SESSION['user_id']]);
}
$rows=$stmt->fetchAll(); $pageTitle='Analysis History'; $activePage='history'; require __DIR__ . '/../includes/header.php'; ?>
<div class="panel"><div class="panel-heading"><div><h2>Soil analysis history</h2><p class="muted">Previously saved soil data records.</p></div><a href="soil-input.php" class="btn btn-primary">＋ Add soil data</a></div>
<?php if (!$rows): ?><div class="empty-state"><div>◷</div><strong>No history available</strong><p>Saved soil data will appear here.</p></div>
<?php else: ?><div class="table-wrap"><table><thead><tr><th>Date</th><th>Submitted by</th><th>Location</th><th>Soil type</th><th>pH</th><th>Moisture</th><th>N</th><th>P</th><th>K</th></tr></thead><tbody>
<?php foreach($rows as $r): ?><tr><td><?= e($r['analysis_date']) ?></td><td><?= e($r['full_name']??'') ?></td><td><?= e($r['location']) ?></td><td><?= e($r['soil_type']??'') ?></td><td><?= e((string)$r['ph_level']) ?></td><td><?= e((string)$r['moisture']) ?></td><td><?= e((string)$r['nitrogen']) ?></td><td><?= e((string)$r['phosphorus']) ?></td><td><?= e((string)$r['potassium']) ?></td></tr><?php endforeach; ?>
</tbody></table></div><?php endif; ?></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
