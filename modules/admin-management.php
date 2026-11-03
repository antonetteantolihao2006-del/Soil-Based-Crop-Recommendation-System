<?php
require_once __DIR__ . '/../includes/auth.php'; require_login();
if (current_user_role() !== 'Admin') { http_response_code(403); exit('Access denied.'); }
$pageTitle='Admin Management'; $activePage='admin'; require __DIR__ . '/../includes/header.php'; ?>
<div class="panel"><h2>Administration</h2><p class="muted">Administrative tools will be connected in the admin feature branch.</p>
<div class="admin-grid"><div class="admin-tile"><strong>User Management</strong><small>Create and manage Admin and Farmer accounts.</small></div><div class="admin-tile"><strong>Crop Management</strong><small>Maintain crop profiles and ideal soil requirements.</small></div><div class="admin-tile"><strong>Tree Management</strong><small>Maintain tree profiles and soil requirements.</small></div><div class="admin-tile"><strong>Soil Criteria Management</strong><small>Maintain soil types and criteria used by the recommendation method.</small></div></div>
<p class="muted">Suggested branch: <code>feature/admin-management</code></p></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
