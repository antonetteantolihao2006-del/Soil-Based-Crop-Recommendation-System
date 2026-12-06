<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/recommendation_engine.php';

require_role('Farmer');

$analysisId = (int)($_GET['analysis_id'] ?? 0);

$q = $pdo->prepare(
    'SELECT sa.*, st.name AS soil_type
     FROM soil_analyses sa
     JOIN soil_types st ON st.id = sa.soil_type_id
     WHERE sa.id = ? AND sa.user_id = ?'
);
$q->execute([$analysisId, (int)$_SESSION['user_id']]);
$soil = $q->fetch();

$analyses = [];
if (!$soil) {
    $s = $pdo->prepare(
        'SELECT id, analysis_date, location
         FROM soil_analyses
         WHERE user_id = ?
         ORDER BY id DESC'
    );
    $s->execute([(int)$_SESSION['user_id']]);
    $analyses = $s->fetchAll();
}

$results = [];
if ($soil) {
    $plants = $pdo->query(
        'SELECT * FROM plants
         WHERE is_active = 1
         ORDER BY FIELD(plant_type, "Crop", "Tree"), name'
    )->fetchAll();

    foreach ($plants as $plant) {
        $plantId = (int)$plant['id'];
        $evaluation = evaluate_plant($pdo, $soil, $plantId);
        $fertilizerGuidance = get_fertilizer_recommendations($pdo, $plantId);

        $results[] = [
            'plant' => $plant,
            'evaluation' => $evaluation,
            'fertilizer' => $fertilizerGuidance
        ];
    }
}

$pageTitle = 'Crop & Tree Recommendation';
$activePage = 'recommendation';
require __DIR__ . '/../includes/header.php';
?>

<div class="panel">
    <div class="panel-heading">
        <div>
            <h2>Research-based plant matching</h2>
            <p class="muted">The system compares your recorded measurements with documented plant criteria.</p>
        </div>
        <a class="btn btn-primary" href="soil-input.php">＋ New soil test</a>
    </div>

    <?php if (!$soil): ?>
        <p>Select a soil analysis to evaluate:</p>

        <?php if (!$analyses): ?>
            <p class="muted">No soil records yet. Enter actual soil test results first.</p>
        <?php else: ?>
            <div class="feature-list">
                <?php foreach ($analyses as $a): ?>
                    <p>
                        <a class="text-link" href="?analysis_id=<?= (int)$a['id'] ?>">
                            Analysis #<?= (int)$a['id'] ?> —
                            <?= e($a['location'] ?: 'Unnamed field') ?>
                            (<?= e($a['analysis_date']) ?>)
                        </a>
                    </p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    <?php else: ?>
        <div class="report-summary">
            <div>
                <small>Selected soil record</small>
                <strong>#<?= (int)$soil['id'] ?> · <?= e($soil['location'] ?: 'Unnamed field') ?></strong>
                <small><?= e($soil['test_type'] ?? 'Test type not recorded') ?> · <?= e($soil['analysis_date']) ?></small>
            </div>
        </div>

        <?php if (!$results): ?>
            <p class="muted">No active crop or tree profiles have been added by the administrator yet.</p>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Plant</th>
                            <th>Type</th>
                            <th>Comparison result</th>
                            <th>Criteria matched</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($results as $r): ?>
                            <tr>
                                <td>
                                    <strong><?= e($r['plant']['name']) ?></strong><br>
                                    <small><?= e($r['plant']['scientific_name'] ?? '') ?></small>
                                </td>
                                <td><?= e($r['plant']['plant_type']) ?></td>
                                <td><?= e($r['evaluation']['label']) ?></td>
                                <td><?= (int)$r['evaluation']['matched'] ?> / 5</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <?php foreach ($results as $r): ?>
                <div class="panel">
                    <h3><?= e($r['plant']['name']) ?> — <?= e($r['evaluation']['label']) ?></h3>
                    <p class="muted"><?= e($r['plant']['description'] ?? '') ?></p>

                    <?php if (empty($r['evaluation']['details'])): ?>
                        <p>
                            Not enough comparable research criteria were found for all five parameters.
                            This is not a finding that the plant is unsuitable. Check the testing method,
                            units, and missing evidence criteria.
                        </p>
                    <?php else: ?>
                        <ul class="feature-list">
                            <?php foreach ($r['evaluation']['details'] as $d): ?>
                                <li>
                                    <strong><?= e(ucfirst($d['parameter'])) ?>:</strong>
                                    <?= $d['ok'] ? 'Matches' : 'Outside documented range' ?> —
                                    <?= e($d['range']) ?><br>
                                    <small>
                                        <?= e($d['note']) ?>
                                        Source: <?= e($d['source']) ?>
                                        <?php if (!empty($d['url'])): ?>
                                            (<?= e($d['url']) ?>)
                                        <?php endif; ?>
                                    </small>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>

                    <div class="panel">
                        <h4>Research-based fertilizer application guidance</h4>
                        <p class="muted">
                            These are references recorded by the administrator from the cited publications.
                            They are not personalized fertilizer prescriptions and are not part of the soil suitability score.
                            Follow the source conditions and local agricultural advice before applying fertilizer.
                        </p>

                        <?php if (empty($r['fertilizer'])): ?>
                            <p class="muted">No fertilizer application guidance has been recorded for this plant yet.</p>
                        <?php else: ?>
                            <div class="table-wrap">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>Nutrient</th>
                                            <th>Application Rate</th>
                                            <th>Timing</th>
                                            <th>Conditions / Instructions</th>
                                            <th>Research Evidence</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($r['fertilizer'] as $f): ?>
                                            <tr>
                                                <td><?= e($f['nutrient']) ?></td>
                                                <td>
                                                    <?= $f['min_rate'] !== null ? e((string)$f['min_rate']) : '—' ?>
                                                    –
                                                    <?= $f['max_rate'] !== null ? e((string)$f['max_rate']) : '—' ?>
                                                    <?= e($f['rate_unit']) ?>
                                                </td>
                                                <td><?= e($f['application_timing'] ?: 'Not specified') ?></td>
                                                <td><?= e($f['conditions'] ?: 'Not specified') ?></td>
                                                <td>
                                                    <strong><?= e($f['source_title']) ?></strong>
                                                    <?php if (!empty($f['source_authors'])): ?>
                                                        <br><small><?= e($f['source_authors']) ?></small>
                                                    <?php endif; ?>
                                                    <?php if (!empty($f['source_year'])): ?>
                                                        <br><small><?= e((string)$f['source_year']) ?></small>
                                                    <?php endif; ?>
                                                    <br><small><?= e($f['evidence_note']) ?></small>
                                                    <?php if (!empty($f['source_url'])): ?>
                                                        <br><small><?= e($f['source_url']) ?></small>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
