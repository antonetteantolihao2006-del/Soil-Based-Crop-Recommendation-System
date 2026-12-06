
<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('Admin');

$notice = '';
$error = '';
$editPlant = null;

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $action = $_POST['action'] ?? '';

    try {

        // ADD PLANT
        if ($action === 'plant') {

            $name = trim($_POST['name'] ?? '');
            $type = $_POST['plant_type'] ?? '';
            $scientific = trim($_POST['scientific_name'] ?? '');
            $description = trim($_POST['description'] ?? '');

            if ($name === '' || !in_array($type, ['Crop', 'Tree'], true)) {
                throw new Exception('Enter a valid plant name and type.');
            }

            $stmt = $pdo->prepare(
                'INSERT INTO plants
                (name, plant_type, scientific_name, description)
                VALUES (?, ?, ?, ?)'
            );

            $stmt->execute([
                $name,
                $type,
                $scientific,
                $description
            ]);

            header('Location: admin-management.php?plant_added=1#plant-list');
            exit;
        }

        // UPDATE PLANT
        if ($action === 'update_plant') {

            $id = (int)($_POST['plant_id'] ?? 0);
            $name = trim($_POST['name'] ?? '');
            $type = $_POST['plant_type'] ?? '';
            $scientific = trim($_POST['scientific_name'] ?? '');
            $description = trim($_POST['description'] ?? '');

            if (
                $id <= 0 ||
                $name === '' ||
                !in_array($type, ['Crop', 'Tree'], true)
            ) {
                throw new Exception('Please provide valid plant information.');
            }

            $stmt = $pdo->prepare(
                'UPDATE plants
                 SET name = ?,
                     plant_type = ?,
                     scientific_name = ?,
                     description = ?
                 WHERE id = ?'
            );

            $stmt->execute([
                $name,
                $type,
                $scientific,
                $description,
                $id
            ]);

            header('Location: admin-management.php?plant_updated=1#plant-list');
            exit;
        }

        // ADD RESEARCH SOURCE
        if ($action === 'source') {

            $stmt = $pdo->prepare(
                'INSERT INTO research_sources
                (title, authors, publication_year, publisher, doi_or_url, notes)
                VALUES (?, ?, ?, ?, ?, ?)'
            );

            $stmt->execute([
                trim($_POST['title'] ?? ''),
                trim($_POST['authors'] ?? ''),
                ($_POST['publication_year'] ?? '') ?: null,
                trim($_POST['publisher'] ?? ''),
                trim($_POST['doi_or_url'] ?? ''),
                trim($_POST['notes'] ?? '')
            ]);

            $notice = 'Research source saved.';
        }

        // ADD PLANT CRITERION
        if ($action === 'criterion') {

            $isCategory = ($_POST['input_type'] ?? '') === 'category';

            $plantId = (int)($_POST['plant_id'] ?? 0);
            $sourceId = (int)($_POST['source_id'] ?? 0);

            if ($plantId <= 0 || $sourceId <= 0) {
                throw new Exception('Select a valid plant and research source.');
            }

            $stmt = $pdo->prepare(
                'INSERT INTO plant_criteria
                (plant_id, parameter, input_type, method_key, unit,
                 min_value, max_value, min_class, max_class,
                 evidence_note, source_id)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)'
            );

            $stmt->execute([
                $plantId,
                $_POST['parameter'],
                $_POST['input_type'],
                trim($_POST['method_key'] ?? ''),
                trim($_POST['unit'] ?? '') ?: null,
                $isCategory ? null : $_POST['min_value'],
                $isCategory ? null : $_POST['max_value'],
                $isCategory ? $_POST['min_class'] : null,
                $isCategory ? $_POST['max_class'] : null,
                trim($_POST['evidence_note'] ?? ''),
                $sourceId
            ]);

            $notice = 'Research-backed criterion saved.';
        }

        // TOGGLE PLANT STATUS
        if ($action === 'toggle') {

            $id = (int)($_POST['plant_id'] ?? 0);

            $stmt = $pdo->prepare(
                'UPDATE plants
                 SET is_active = 1 - is_active
                 WHERE id = ?'
            );

            $stmt->execute([$id]);

            header('Location: admin-management.php?plant_status=1#plant-list');
            exit;
        }

    } catch (Throwable $e) {
        $error = 'Could not save the information: ' . $e->getMessage();
    }
}

// Success messages
if (isset($_GET['plant_added'])) {
    $notice = 'Plant profile added successfully.';
}

if (isset($_GET['plant_updated'])) {
    $notice = 'Plant profile updated successfully.';
}

if (isset($_GET['plant_status'])) {
    $notice = 'Plant status updated successfully.';
}

// Get plant selected for editing
if (isset($_GET['edit'])) {

    $editId = (int)$_GET['edit'];

    $stmt = $pdo->prepare(
        'SELECT * FROM plants WHERE id = ? LIMIT 1'
    );

    $stmt->execute([$editId]);
    $editPlant = $stmt->fetch();

    if (!$editPlant) {
        $error = 'Plant profile not found.';
    }
}

// Get plants and criteria counts
$plants = $pdo->query(
    'SELECT p.*, COUNT(pc.id) AS criteria_count
     FROM plants p
     LEFT JOIN plant_criteria pc ON pc.plant_id = p.id
     GROUP BY p.id
     ORDER BY p.plant_type, p.name'
)->fetchAll();

// Get research sources
$sources = $pdo->query(
    'SELECT * FROM research_sources ORDER BY created_at DESC'
)->fetchAll();

$pageTitle = 'Admin Management';
$activePage = 'admin';

require __DIR__ . '/../includes/header.php';
?>

<div class="panel">

    <h2>Research Database Management</h2>

    <p class="muted">
        Only add values explicitly supported by the selected publication
        or official technical source. Record the method, unit, and study
        context accurately.
    </p>

    <?php if ($notice): ?>
        <div class="alert success"><?= e($notice) ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert error"><?= e($error) ?></div>
    <?php endif; ?>

</div>

<!-- PLANT MANAGEMENT -->

<div class="panel" id="plants">

    <h3>1. Add a Crop or Tree</h3>

    <form method="post" class="data-form">

        <input type="hidden" name="action" value="plant">

        <label>
            Plant Name
            <input name="name" required>
        </label>

        <label>
            Type
            <select name="plant_type" required>
                <option value="Crop">Crop</option>
                <option value="Tree">Tree</option>
            </select>
        </label>

        <label>
            Scientific Name
            <input name="scientific_name">
        </label>

        <label class="full-width">
            Description
            <textarea name="description"></textarea>
        </label>

        <div class="form-actions">
            <button class="btn btn-primary" type="submit">
                Add Plant
            </button>
        </div>

    </form>

</div>

<!-- EDIT PLANT -->

<?php if ($editPlant): ?>

<div class="panel" id="edit-plant">

    <h3>Edit Plant Profile</h3>

    <form method="post" class="data-form">

        <input type="hidden" name="action" value="update_plant">

        <input
            type="hidden"
            name="plant_id"
            value="<?= (int)$editPlant['id'] ?>"
        >

        <label>
            Plant Name
            <input
                name="name"
                required
                value="<?= e($editPlant['name']) ?>"
            >
        </label>

        <label>
            Type
            <select name="plant_type" required>
                <option value="Crop"
                    <?= $editPlant['plant_type'] === 'Crop' ? 'selected' : '' ?>>
                    Crop
                </option>

                <option value="Tree"
                    <?= $editPlant['plant_type'] === 'Tree' ? 'selected' : '' ?>>
                    Tree
                </option>
            </select>
        </label>

        <label>
            Scientific Name
            <input
                name="scientific_name"
                value="<?= e($editPlant['scientific_name'] ?? '') ?>"
            >
        </label>

        <label class="full-width">
            Description
            <textarea name="description"><?= e($editPlant['description'] ?? '') ?></textarea>
        </label>

        <div class="form-actions">

            <button class="btn btn-primary" type="submit">
                Save Changes
            </button>

            <a href="admin-management.php#plant-list"
               class="btn btn-secondary">
                Cancel
            </a>

        </div>

    </form>

</div>

<?php endif; ?>

<!-- RESEARCH SOURCES -->

<div class="panel" id="sources">

    <h3>2. Add Research Source</h3>

    <form method="post" class="data-form">

        <input type="hidden" name="action" value="source">

        <label>
            Paper / Document Title
            <input name="title" required>
        </label>

        <label>
            Authors
            <input name="authors">
        </label>

        <label>
            Publication Year
            <input
                type="number"
                name="publication_year"
                min="1900"
                max="2100"
            >
        </label>

        <label>
            Journal / Publisher
            <input name="publisher">
        </label>

        <label class="full-width">
            DOI or Official URL
            <input name="doi_or_url">
        </label>

        <label class="full-width">
            Study Context / Notes
            <textarea name="notes"></textarea>
        </label>

        <div class="form-actions">
            <button class="btn btn-primary" type="submit">
                Save Source
            </button>
        </div>

    </form>

</div>

<!-- PLANT SOIL CRITERIA -->

<div class="panel" id="criteria">

    <h3>3. Add a Plant's Soil Criterion</h3>

    <form method="post" class="data-form">

        <input type="hidden" name="action" value="criterion">

        <label>
            Plant
            <select name="plant_id" required>
                <option value="">Select Plant</option>

                <?php foreach ($plants as $p): ?>
                    <option value="<?= (int)$p['id'] ?>">
                        <?= e($p['name'] . ' (' . $p['plant_type'] . ')') ?>
                    </option>
                <?php endforeach; ?>

            </select>
        </label>

        <label>
            Parameter
            <select name="parameter" required>
                <option value="ph">pH</option>
                <option value="moisture">Moisture</option>
                <option value="nitrogen">Nitrogen</option>
                <option value="phosphorus">Phosphorus</option>
                <option value="potassium">Potassium</option>
            </select>
        </label>

        <label>
            Criterion Type
            <select name="input_type" id="criterionType">
                <option value="numeric">
                    Numeric Range (Laboratory / Instrument)
                </option>
                <option value="category">
                    STK Category Range
                </option>
            </select>
        </label>

        <label>
            Exact Method Key
            <input
                name="method_key"
                required
                placeholder="e.g. Olsen, Bray-I, pH-water-1:1, STK"
            >
        </label>

        <div id="numericCriteria">

            <label>
                Minimum Value
                <input type="number" step="0.0001" name="min_value">
            </label>

            <label>
                Maximum Value
                <input type="number" step="0.0001" name="max_value">
            </label>

            <label>
                Unit
                <input name="unit" placeholder="e.g. mg/kg, %, pH">
            </label>

        </div>

        <div id="categoryCriteria" hidden>

            <label>
                Minimum STK Category
                <select name="min_class">
                    <option value="1">Low</option>
                    <option value="2">Medium</option>
                    <option value="3">High</option>
                </select>
            </label>

            <label>
                Maximum STK Category
                <select name="max_class">
                    <option value="1">Low</option>
                    <option value="2">Medium</option>
                    <option value="3" selected>High</option>
                </select>
            </label>

        </div>

        <label>
            Research Source
            <select name="source_id" required>
                <option value="">Select Source</option>

                <?php foreach ($sources as $s): ?>
                    <option value="<?= (int)$s['id'] ?>">
                        <?= e($s['title']) ?>
                    </option>
                <?php endforeach; ?>

            </select>
        </label>

        <label class="full-width">
            Evidence Note / Conditions
            <textarea
                name="evidence_note"
                required
                placeholder="Include crop, soil context, region, study conditions, and interpretation."
            ></textarea>
        </label>

        <div class="form-actions">
            <button class="btn btn-primary" type="submit">
                Save Criterion
            </button>
        </div>

    </form>

    <p class="form-hint">
        Do not create a criterion from a crop nutrient uptake value if it
        is not a soil-test suitability threshold. Only enter criteria
        supported by the cited source.
    </p>

</div>

<!-- PLANT PROFILES TABLE -->

<div class="panel" id="plant-list">

    <h3>Plant Profiles</h3>

    <div class="table-wrap">

        <table>

           <thead>
    <tr>
        <th>Plant</th>
        <th>Type</th>
        <th>Description</th>
        <th>Criteria</th>
        <th>Status</th>
        <th>Actions</th>
    </tr>
</thead>

            <tbody>

                <?php foreach ($plants as $p): ?>

                    <tr>

                        <td>
                            <?= e($p['name']) ?>
                            <br>
                            <small>
                                <?= e($p['scientific_name'] ?? '') ?>
                            </small>
                        </td>

                        <td><?= e($p['plant_type']) ?></td>

<td>
    <?= !empty($p['description'])
        ? e($p['description'])
        : 'No description available.' ?>
</td>

<td><?= (int)$p['criteria_count'] ?></td>

                        <td>
                            <?= (int)$p['is_active'] === 1 ? 'Active' : 'Inactive' ?>
                        </td>

                        <td>

                            <div class="form-actions">

                                <a
                                    class="btn btn-secondary"
                                    href="admin-management.php?edit=<?= (int)$p['id'] ?>#edit-plant"
                                >
                                    Edit
                                </a>

                                <form method="post"
                                      onsubmit="return confirm('Change this plant profile status?');">

                                    <input
                                        type="hidden"
                                        name="action"
                                        value="toggle"
                                    >

                                    <input
                                        type="hidden"
                                        name="plant_id"
                                        value="<?= (int)$p['id'] ?>"
                                    >

                                    <button class="btn btn-secondary" type="submit">
                                        <?= (int)$p['is_active'] === 1
                                            ? 'Deactivate'
                                            : 'Activate' ?>
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                <?php endforeach; ?>

                <?php if (empty($plants)): ?>
                    <tr>
                        <td colspan="6">No plant profiles available.</td>
                    </tr>
                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<script>
const ct = document.getElementById('criterionType');
const nc = document.getElementById('numericCriteria');
const cc = document.getElementById('categoryCriteria');

function flip() {
    const isCategory = ct.value === 'category';

    nc.hidden = isCategory;
    cc.hidden = !isCategory;
}

ct.addEventListener('change', flip);
flip();
</script>

<?php require __DIR__ . '/../includes/footer.php'; ?>
