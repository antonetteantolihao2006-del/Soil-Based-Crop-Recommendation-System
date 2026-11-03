<?php
require_once __DIR__ . '/../includes/auth.php'; require_login();
$pageTitle='Decision Support'; $activePage='decision-support'; require __DIR__ . '/../includes/header.php'; ?>
<div class="module-hero"><div class="module-symbol">⌁</div><div><span class="pill">Feature branch placeholder</span><h2>Farm Decision Support</h2><p>Present practical guidance based on the soil analysis and recommendation results.</p></div></div>
<div class="panel"><h3>Planned functionality</h3><ul class="feature-list"><li>Explain why a crop or tree received its suitability rating</li><li>Show soil conditions that may need improvement</li><li>Provide general planting considerations</li><li>Encourage farmers to confirm important decisions with local agricultural experts</li></ul><p class="muted">Suggested branch: <code>feature/decision-support</code></p></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
