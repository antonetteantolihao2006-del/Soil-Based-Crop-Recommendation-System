<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';

require_role('Admin');

$notice = '';
$error = '';
$editFarmer = null;

// Handle account actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $action = $_POST['action'] ?? '';

    try {

        // Update Farmer information
        if ($action === 'update') {

            $id = (int)($_POST['farmer_id'] ?? 0);
            $name = trim($_POST['full_name'] ?? '');
            $email = trim($_POST['email'] ?? '');

            if ($id <= 0 || $name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                throw new Exception('Please enter a valid name and email address.');
            }

            $check = $pdo->prepare(
                "SELECT id FROM users
                 WHERE email = ? AND id != ?
                 LIMIT 1"
            );
            $check->execute([$email, $id]);

            if ($check->fetch()) {
                throw new Exception('That email address is already being used.');
            }

            $stmt = $pdo->prepare(
                "UPDATE users
                 SET full_name = ?, email = ?
                 WHERE id = ? AND role = 'Farmer'"
            );

            $stmt->execute([$name, $email, $id]);

            if ($stmt->rowCount() === 0) {
                $checkFarmer = $pdo->prepare(
                    "SELECT id FROM users WHERE id = ? AND role = 'Farmer'"
                );
                $checkFarmer->execute([$id]);

                if (!$checkFarmer->fetch()) {
                    throw new Exception('Farmer account not found.');
                }
            }

            header('Location: user-management.php?updated=1');
            exit;
        }

        // Activate or deactivate Farmer
        if ($action === 'toggle') {

            $id = (int)($_POST['farmer_id'] ?? 0);

            if ($id <= 0) {
                throw new Exception('Invalid Farmer account.');
            }

            $stmt = $pdo->prepare(
                "UPDATE users
                 SET is_active = IF(is_active = 1, 0, 1)
                 WHERE id = ? AND role = 'Farmer'"
            );

            $stmt->execute([$id]);

            if ($stmt->rowCount() === 0) {
                throw new Exception('Farmer account not found or its status was unchanged.');
            }

            header('Location: user-management.php?status=changed');
            exit;
        }

    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}

if (isset($_GET['updated'])) {
    $notice = 'Farmer information updated successfully.';
}

if (isset($_GET['status'])) {
    $notice = 'Farmer account status updated successfully.';
}

// Get Farmer selected for editing
if (isset($_GET['edit'])) {

    $editId = (int)$_GET['edit'];

    $stmt = $pdo->prepare(
        "SELECT id, full_name, email
         FROM users
         WHERE id = ? AND role = 'Farmer'
         LIMIT 1"
    );

    $stmt->execute([$editId]);
    $editFarmer = $stmt->fetch();

    if (!$editFarmer) {
        $error = 'Farmer account not found.';
    }
}

// Get all Farmer accounts
$stmt = $pdo->query(
    "SELECT id, full_name, email, is_active, created_at
     FROM users
     WHERE role = 'Farmer'
     ORDER BY full_name ASC"
);

$farmers = $stmt->fetchAll();
$totalFarmers = count($farmers);

$activeFarmers = 0;
$inactiveFarmers = 0;

foreach ($farmers as $farmer) {
    if ((int)$farmer['is_active'] === 1) {
        $activeFarmers++;
    } else {
        $inactiveFarmers++;
    }
}

$pageTitle = 'User Management';
$activePage = 'users';

require __DIR__ . '/../includes/header.php';
?>

<div class="welcome-panel">
    <div>
        <span class="eyebrow light">ADMINISTRATION</span>
        <h2>Farmer Accounts</h2>
        <p>View, update, and manage registered Farmer accounts.</p>
    </div>
    <div class="welcome-icon">👥</div>
</div>

<?php if ($notice): ?>
    <div class="alert success"><?= e($notice) ?></div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="alert error"><?= e($error) ?></div>
<?php endif; ?>

<div class="stats-grid">

    <article class="stat-card">
        <p>Total Farmers</p>
        <strong><?= $totalFarmers ?></strong>
        <small>Registered accounts</small>
    </article>

    <article class="stat-card">
        <p>Active Farmers</p>
        <strong><?= $activeFarmers ?></strong>
        <small>Can sign in</small>
    </article>

    <article class="stat-card">
        <p>Inactive Farmers</p>
        <strong><?= $inactiveFarmers ?></strong>
        <small>Cannot sign in</small>
    </article>

</div>

<?php if ($editFarmer): ?>

<div class="panel">
    <h2>Edit Farmer Account</h2>

    <form method="post" class="data-form">

        <input type="hidden" name="action" value="update">

        <input
            type="hidden"
            name="farmer_id"
            value="<?= (int)$editFarmer['id'] ?>"
        >

        <label>
            Full Name
            <input
                type="text"
                name="full_name"
                maxlength="120"
                required
                value="<?= e($editFarmer['full_name']) ?>"
            >
        </label>

        <label>
            Email Address
            <input
                type="email"
                name="email"
                maxlength="160"
                required
                value="<?= e($editFarmer['email']) ?>"
            >
        </label>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                Save Changes
            </button>

            <a href="user-management.php" class="btn btn-secondary">
                Cancel
            </a>
        </div>

    </form>
</div>

<?php endif; ?>

<div class="section-heading">
    <div>
        <h2>Registered Farmers</h2>
        <p class="muted">Manage your Farmer accounts below.</p>
    </div>

    <a href="/Soil-Based-Crop-Recommendation-System/create-farmer.php"
   class="btn btn-primary">
    + Create Farmer Account
</a>
</div>

<div class="panel">

    <div class="table-wrap">
        <table>

            <thead>
                <tr>
                    <th>#</th>
                    <th>Full Name</th>
                    <th>Email Address</th>
                    <th>Status</th>
                    <th>Date Registered</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

            <?php if (empty($farmers)): ?>

                <tr>
                    <td colspan="6">No Farmer accounts found.</td>
                </tr>

            <?php else: ?>

                <?php foreach ($farmers as $index => $farmer): ?>

                    <tr>

                        <td><?= $index + 1 ?></td>

                        <td><?= e($farmer['full_name']) ?></td>

                        <td><?= e($farmer['email']) ?></td>

                        <td>
                            <?php if ((int)$farmer['is_active'] === 1): ?>
                                <span class="status-badge">Active</span>
                            <?php else: ?>
                                <span class="status-badge">Inactive</span>
                            <?php endif; ?>
                        </td>

                        <td>
                            <?= e($farmer['created_at'] ?? '') ?>
                        </td>

                        <td>
                            <div class="form-actions">

                                <a
                                    class="btn btn-secondary"
                                    href="user-management.php?edit=<?= (int)$farmer['id'] ?>"
                                >
                                    Edit
                                </a>

                                <form method="post"
                                      onsubmit="return confirm('Are you sure you want to change this account status?');">

                                    <input type="hidden" name="action" value="toggle">

                                    <input
                                        type="hidden"
                                        name="farmer_id"
                                        value="<?= (int)$farmer['id'] ?>"
                                    >

                                    <button
                                        type="submit"
                                        class="btn btn-secondary"
                                    >
                                        <?= (int)$farmer['is_active'] === 1
                                            ? 'Deactivate'
                                            : 'Activate' ?>
                                    </button>

                                </form>

                            </div>
                        </td>

                    </tr>

                <?php endforeach; ?>

            <?php endif; ?>

            </tbody>

        </table>
    </div>

</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>