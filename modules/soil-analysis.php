<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

require_login();

$pageTitle = 'Soil Analysis';
$activePage = 'soil-analysis';

// Retrieve the logged-in farmer's soil records
$stmt = $pdo->prepare(
    'SELECT
        sa.id,
        sa.analysis_date,
        sa.location,
        st.name AS soil_type,
        sa.ph_level,
        sa.moisture,
        sa.nitrogen,
        sa.phosphorus,
        sa.potassium
     FROM soil_analyses sa
     LEFT JOIN soil_types st
        ON st.id = sa.soil_type_id
     WHERE sa.user_id = ?
     ORDER BY sa.analysis_date DESC'
);

$stmt->execute([$_SESSION['user_id']]);
$analyses = $stmt->fetchAll();
// Get crop pH requirements
$cropStmt = $pdo->query(
    "SELECT
        c.name,
        cr.ideal_ph_min,
        cr.ideal_ph_max
     FROM crop_requirements cr
     JOIN crops c ON c.id = cr.crop_id
     WHERE c.is_active = 1
     AND cr.ideal_ph_min IS NOT NULL
     AND cr.ideal_ph_max IS NOT NULL"
);

$cropRequirements = $cropStmt->fetchAll();

require __DIR__ . '/../includes/header.php';
?>

<div class="module-hero">
    <div class="module-symbol">◉</div>
    <div>
        <span class="pill">Soil Records</span>
        <h2>Soil Analysis</h2>
        <p>Review your saved soil test results.</p>
    </div>
</div>

<div class="panel">
    <h3>Saved Soil Analysis</h3>

    <?php if (empty($analyses)): ?>

        <p class="muted">
            No soil records found. Please enter soil data first.
        </p>

        <a class="btn btn-primary"
           href="/soil-farm-main/modules/soil-input.php">
            Enter Soil Data
        </a>

    <?php else: ?>

        <?php foreach ($analyses as $record): ?>

            <div class="panel">
                <h3>
                    <?= e($record['location'] ?: 'Unnamed Field') ?>
                </h3>

                <p class="muted">
                    Date:
                    <?= e($record['analysis_date']) ?>
                </p>

                <p>
                    <strong>Soil Type:</strong>
                    <?= e($record['soil_type']) ?>
                </p>

                <div class="feature-list">
                    <p>pH Level: <strong><?= e($record['ph_level']) ?></strong></p>
                    <h4>Banana pH Evaluation</h4>

                    <?php foreach ($cropRequirements as $crop): ?>

                        <?php
                        $ph = (float) $record['ph_level'];
                        $min = (float) $crop['ideal_ph_min'];
                        $max = (float) $crop['ideal_ph_max'];

                        if ($ph < $min) {
                            $phStatus = 'Below the preferred range';
                        } elseif ($ph > $max) {
                            $phStatus = 'Above the preferred range';
                        } else {
                            $phStatus = 'Within the preferred range';
                        }
                        ?>

                        <p>
                            <strong><?= e($crop['name']) ?>:</strong>
                            <?= e($phStatus) ?>
                            (Preferred pH: <?= e($min) ?>–<?= e($max) ?>)
                        </p>

                    <?php endforeach; ?>

                    <p>Moisture: <strong><?= e($record['moisture']) ?>%</strong></p>

                    <p>Nitrogen (N): <strong><?= e($record['nitrogen']) ?></strong></p>

                    <p>Phosphorus (P): <strong><?= e($record['phosphorus']) ?></strong></p>

                    <p>Potassium (K): <strong><?= e($record['potassium']) ?></strong></p>
                </div>

                <p class="muted">
                    These are the recorded soil measurements.
                    Suitability evaluation will be added using
                    verified agricultural criteria.
                </p>
            </div>

        <?php endforeach; ?>

    <?php endif; ?>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
