
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function is_logged_in(): bool {
    return isset($_SESSION['user_id']);
}

function require_login(): void {

    if (!is_logged_in()) {
        header('Location: /soil-farm-main/login.php');
        exit;
    }

    // Connect to the database if it has not been loaded yet.
    require_once __DIR__ . '/../config/database.php';

    global $pdo;

    $stmt = $pdo->prepare(
        "SELECT id, full_name, role, is_active
         FROM users
         WHERE id = ?
         LIMIT 1"
    );

    $stmt->execute([(int)$_SESSION['user_id']]);
    $user = $stmt->fetch();

    // Reject deleted or deactivated accounts.
    if (!$user || (int)$user['is_active'] !== 1) {

        $_SESSION = [
            'auth_error' => 'Your account is inactive or unavailable. Please contact the administrator.'
        ];

        session_regenerate_id(true);

        header('Location: /soil-farm-main/login.php');
        exit;
    }

    // Refresh session information from the database.
    $_SESSION['full_name'] = $user['full_name'];
    $_SESSION['role'] = $user['role'];
}

function require_role(string $requiredRole): void {

    require_login();

    if (current_user_role() !== $requiredRole) {
        http_response_code(403);
        exit('Access denied. You do not have permission to view this page.');
    }
}

function current_user_name(): string {
    return $_SESSION['full_name'] ?? 'User';
}

function current_user_role(): string {
    return $_SESSION['role'] ?? 'Farmer';
}

function e(?string $value): string {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}
