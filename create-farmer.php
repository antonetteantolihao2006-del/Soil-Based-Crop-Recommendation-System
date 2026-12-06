
<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';

require_role('Admin');

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
        $error = 'Enter a valid name and email. Password must be at least 8 characters.';
    } else {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $error = 'This email address is already registered.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare(
                "INSERT INTO users (full_name, email, password_hash, role) VALUES (?, ?, ?, 'Farmer')"
            );
            $stmt->execute([$name, $email, $hash]);
            $success = 'Farmer account created successfully!';
        }
    }
}

$pageTitle = 'Create Farmer Account';
$activePage = '';
require __DIR__ . '/includes/header.php';
?>

<div class="panel">
    <div class="panel-heading">
        <div>
            <h2>Create Farmer Account</h2>
            <p class="muted">Register a new farmer who can access the Farmer workspace.</p>
        </div>
    </div>

    <?php if ($success): ?>
        <div class="alert success"><?= e($success) ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="POST" class="form-stack">
        <label>Farmer's Full Name
            <input type="text" name="full_name" required>
        </label>

        <label>Email Address
            <input type="email" name="email" required>
        </label>

        <label>Password (minimum 8 characters)
            <input type="password" name="password" minlength="8" required>
        </label>

        <button type="submit" class="btn btn-primary">Create Farmer Account</button>
    </form>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
