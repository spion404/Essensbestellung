<?php

// $catalogDetails: importierte Textfelder; $escape: HTML-Escaping der aufrufenden Seite.
$catalogLabels = [
    'properties' => 'Eigenschaften',
    'origin' => 'Herkunft',
    'allergens' => 'Allergene',
    'traces' => 'Mögliche Spuren',
    'information' => 'Generelle Informationen',
];
// Nur die Importvorschau hat keine separate Unterkategorie.
if ($showCatalogSubcategory ?? false) {
    $catalogLabels = ['subcategory' => 'Unterkategorie'] + $catalogLabels;
}
$hasCatalogDetails = false;
foreach (array_keys($catalogLabels) as $catalogKey) {
    if (($catalogDetails[$catalogKey] ?? '') !== '') {
        $hasCatalogDetails = true;
        break;
    }
}
?>
<?php if ($hasCatalogDetails): ?>
    <details class="catalog-details">
        <summary>Produktdetails</summary>
        <dl>
            <?php foreach ($catalogLabels as $catalogKey => $catalogLabel): ?>
                <?php $catalogValue = $catalogDetails[$catalogKey] ?? ''; ?>
                <?php if ($catalogValue !== '' || in_array($catalogKey, ['allergens', 'traces'], true)): ?>
                    <dt><?= $escape($catalogLabel) ?></dt>
                    <dd><?= $catalogValue !== '' ? $escape($catalogValue) : 'Keine Angabe im Katalog' ?></dd>
                <?php endif; ?>
            <?php endforeach; ?>
        </dl>
        <p>Katalogangaben. Bei Allergien die aktuelle Verpackung prüfen.</p>
    </details>
<?php endif; ?>
