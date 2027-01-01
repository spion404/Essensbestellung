<?php

declare(strict_types=1);

$escape = static fn (mixed $value): string =>
    htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hilfe zur Bestellung – <?= $escape($group['name']) ?></title>
    <?php require dirname(__DIR__) . '/partials/favicon.php'; ?>
    <link rel="stylesheet" href="/assets/app.css?v=3">
</head>
<body>
<?php $groupPage = 'help'; require __DIR__ . '/header.php'; ?>
<main class="app-container">
    <div class="page-header">
        <div class="page-header__copy">
            <p class="eyebrow">Hilfe für Gruppen</p>
            <h1>So bestellst du für deine Gruppe</h1>
            <p class="lead">Bestellschluss ist jeweils am Vortag um
                <strong><?= $escape(substr((string) $settings['order_cutoff_time'], 0, 5)) ?> Uhr</strong>.
                Erst wenn beim Liefertag «Bestätigt» steht, ist die Bestellung eingegangen.</p>
        </div>
    </div>
    <section class="panel">
        <h2>1. Liefertag wählen</h2>
        <p>Öffne «Bestellungen». Prüfe den Gruppennamen, das Lieferdatum und die Frist.
            Wähle «Bestellung erfassen» oder «Entwurf fortsetzen».
            Fehlt ein Tag? Lass die Teilnehmerzahlen von der Administration prüfen.</p>
        <h2>2. Produkte und Packungen wählen</h2>
        <p>Gib zum Beispiel «Brot» ein und drücke Enter oder «Filtern».
            Du kannst zusätzlich eine Kategorie wählen. «Filter zurücksetzen» zeigt wieder alle Produkte.
            Bereits eingegebene Mengen bleiben auch bei ausgeblendeten Artikeln erhalten.</p>
        <p>Tippe auf + oder − oder gib die Anzahl direkt ein. Zwei Packungen à 500 g ergeben 1 kg.
            Mit 0 entfernst du einen Artikel. Unter «Produktdetails» findest du zusätzliche Katalogangaben,
            sofern vorhanden. Bei Allergien immer die aktuelle Verpackung prüfen.</p>
        <h2>3. Budget prüfen und Entwurf speichern</h2>
        <p>Unten siehst du Tagesbudget, Warenwert und Restbetrag. Eine Überschreitung löst eine Warnung aus.
            Überträge und Rundungen siehst du in der Übersicht. Kläre Mehrkosten mit der Lagerleitung.</p>
        <p>Wähle vor einer Pause «Entwurf speichern». Ein Entwurf wird nicht automatisch abgeschickt.
            Falls du die Hilfe aus der Erfassung geöffnet hast, wechsle zum ursprünglichen Tab zurück.</p>
        <h2>4. Bestellung abschliessen</h2>
        <p>«Bestellung prüfen» speichert den Entwurf. Kontrolliere Datum, Mengen und Total.
            Mit «Bestellung bearbeiten» kannst du noch korrigieren.
            Tippe vor Bestellschluss auf <strong>«Bestellung definitiv bestätigen»</strong>.</p>
        <p>Öffne danach «Bestellung anzeigen», um das PDF herunterzuladen. Nach der Bestätigung
            oder nach Ablauf der Frist kann nur die Administration helfen. Melde dich auf gemeinsam
            genutzten Geräten zum Schluss ab.</p>
        <a class="button" href="/group/">Zu den Bestellungen</a>
    </section>
</main>
</body>
</html>
