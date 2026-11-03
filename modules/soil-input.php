<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();
$soilTypes = $pdo->query('SELECT id, name FROM soil_types ORDER BY name')->fetchAll();
$success = ''; $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $soilTypeId = (int)($_POST['soil_type_id'] ?? 0);
    $ph = filter_var($_POST['ph_level'] ?? null, FILTER_VALIDATE_FLOAT);
    $moisture = filter_var($_POST['moisture'] ?? null, FILTER_VALIDATE_FLOAT);
    $nitrogen = filter_var($_POST['nitrogen'] ?? null, FILTER_VALIDATE_FLOAT);
    $phosphorus = filter_var($_POST['phosphorus'] ?? null, FILTER_VALIDATE_FLOAT);
    $potassium = filter_var($_POST['potassium'] ?? null, FILTER_VALIDATE_FLOAT);
    $location = trim($_POST['location'] ?? '');
    if (!$soilTypeId || $ph === false || $ph < 0 || $ph > 14 || $moisture === false || $nitrogen === false || $phosphorus === false || $potassium === false) {
        $error = 'Please complete all soil values. pH must be between 0 and 14.';
    } else {
        $stmt = $pdo->prepare('INSERT INTO soil_analyses (user_id, soil_type_id, ph_level, moisture, nitrogen, phosphorus, potassium, location) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([$_SESSION['user_id'], $soilTypeId, $ph, $moisture, $nitrogen, $phosphorus, $potassium, $location]);
        $success = 'Soil data saved. The analysis and recommendation features will be connected in their feature branches.';
    }
}
$pageTitle = 'Soil Data Input'; $activePage = 'soil-input';
require __DIR__ . '/../includes/header.php';
?>
<div class="panel form-panel"><div class="panel-heading"><div><h2>Enter soil characteristics</h2><p class="muted">Enter results from your soil test or available soil information.</p></div><span class="pill">New record</span></div>
<?php if ($success): ?><div class="alert success"><?= e($success) ?></div><?php endif; ?><?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post" class="data-form">
<label>Soil type<select name="soil_type_id" required><option value="">Select soil type</option><?php foreach ($soilTypes as $soil): ?><option value="<?= (int)$soil['id'] ?>"><?= e($soil['name']) ?></option><?php endforeach; ?></select></label>
<label>Location / field name<input name="location" placeholder="e.g. Field A, Valencia City"></label>
<label>Soil pH (0–14)<input type="number" name="ph_level" min="0" max="14" step="0.01" required placeholder="e.g. 6.5"></label>
<label>Moisture (%)<input type="number" name="moisture" min="0" max="100" step="0.01" required placeholder="e.g. 45"></label>
<label>Nitrogen (N)<input type="number" name="nitrogen" min="0" step="0.01" required placeholder="Enter test value"></label>
<label>Phosphorus (P)<input type="number" name="phosphorus" min="0" step="0.01" required placeholder="Enter test value"></label>
<label>Potassium (K)<input type="number" name="potassium" min="0" step="0.01" required placeholder="Enter test value"></label>
<div class="form-actions"><button class="btn btn-primary" type="submit">Save soil data</button><a class="btn btn-secondary" href="../dashboard.php">Cancel</a></div>
</form><p class="form-hint">Note: Use consistent units for N, P, and K according to the soil-test method your project adopts. This starter version stores the entered values; it does not calculate suitability yet.</p>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
