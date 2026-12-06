<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';

if (is_logged_in()) {
    header('Location: dashboard.php');
    exit;
}

$error = $_SESSION['auth_error'] ?? '';
unset($_SESSION['auth_error']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare(
        'SELECT id, full_name, email, password_hash, role, is_active
         FROM users
         WHERE email = ?
         LIMIT 1'
    );

    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {

        if ((int)$user['is_active'] !== 1) {
            $error = 'Your account is currently deactivated. Please contact the administrator.';
        } else {

            session_regenerate_id(true);

            $_SESSION['user_id'] = (int)$user['id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];

            header('Location: dashboard.php');
            exit;
        }

    } else {
        $error = 'Invalid email or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login | AgriSoil</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="login-page">

<div class="login-card">

    <div class="login-logo">🌱</div>

    <p class="eyebrow centered">
        SOIL-BASED FARM DECISION SUPPORT
    </p>

    <h1>Welcome back</h1>

    <p class="muted centered">
        Sign in to continue to your farm workspace.
    </p>

    <?php if ($error): ?>
        <div class="alert error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post" class="form-stack">

        <label>
            Email address
            <input
                type="email"
                name="email"
                required
                autocomplete="username"
                placeholder="name@example.com"
            >
        </label>

        <label>
            Password
            <input
                type="password"
                name="password"
                required
                autocomplete="current-password"
                placeholder="Enter your password"
            >
        </label>

        <button class="btn btn-primary full" type="submit">
            Sign in
        </button>

    </form>

    <p class="login-note">
        First time setting up?
        <a href="setup-admin.php">Create the first administrator</a>.
    </p>

</div>

</body>
</html>