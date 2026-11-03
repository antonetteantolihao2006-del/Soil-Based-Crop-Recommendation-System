<?php
require_once __DIR__ . '/../includes/auth.php'; require_login();
$pageTitle='Crop & Tree Recommendation'; $activePage='recommendation'; require __DIR__ . '/../includes/header.php'; ?>
<div class="module-hero"><div class="module-symbol">❀</div><div><span class="pill">Feature branch placeholder</span><h2>Crop & Tree Recommendation</h2><p>Identify crops and trees that may be suitable for the recorded soil conditions.</p></div></div>
<div class="panel"><h3>Planned functionality</h3><ul class="feature-list"><li>Compare soil records against crop and tree requirements</li><li>Calculate a suitability score using the approved project method</li><li>Classify results as Suitable, Moderately Suitable, or Not Suitable</li><li>Sort recommendations from highest to lowest suitability</li></ul><p class="muted">Suggested branch: <code>feature/crop-recommendation</code></p></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
