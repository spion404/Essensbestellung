<?php

// Andere Lager können die Datei ersetzen oder für das neutrale Kürzel weglassen.
$brandLogo = '/assets/brand/camp-logo.png';
?>
<?php if (is_file(dirname(__DIR__, 2) . '/public' . $brandLogo)): ?>
    <img class="brand__logo" src="<?= $brandLogo ?>" alt="" width="237" height="300">
<?php else: ?>
    <span class="brand__mark" aria-hidden="true">EB</span>
<?php endif; ?>
