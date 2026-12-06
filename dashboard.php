
<?php
require_once __DIR__ . '/includes/auth.php';

require_login();

if (current_user_role() === 'Admin') {
    header('Location: admin-dashboard.php');
    exit;
}

header('Location: farmer-dashboard.php');
exit;
