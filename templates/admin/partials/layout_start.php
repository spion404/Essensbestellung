<?php

declare(strict_types=1);

use App\Service\AdminSessionService;

$layoutEscape = static function (mixed $value): string {
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
};

$adminPageTitle =
    $adminPageTitle
    ?? 'Administration';

$adminActiveSection =
    $adminActiveSection
    ?? '';

$adminExtraStylesheets =
    $adminExtraStylesheets
    ?? [];

$adminBrandTitle = (string) (
    $settings['camp_name']
    ?? 'Essensbestellung'
);

$adminSessionForLayout =
    new AdminSessionService();

$adminLogoutCsrfToken =
    $adminSessionForLayout->csrfToken();

?>
<!DOCTYPE html>
<html lang="de">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        <?= $layoutEscape($adminPageTitle) ?>
        – Essensbestellung
    </title>

    <?php require dirname(__DIR__, 2) . '/partials/favicon.php'; ?>
    <link rel="stylesheet" href="/assets/app.css?v=3">
    <link rel="stylesheet" href="/assets/admin.css?v=3">

    <?php foreach ($adminExtraStylesheets as $stylesheet): ?>
        <link
            rel="stylesheet"
            href="<?= $layoutEscape($stylesheet) ?>"
        >
    <?php endforeach; ?>
    <?php if (!empty($showProductImages)): ?>
        <script src="/assets/product-images.js" defer></script>
    <?php endif; ?>
</head>

<body>

<header class="topbar">

    <div class="topbar__inner">

        <a
            class="brand"
            href="/admin/orders.php"
        >

            <?php require dirname(__DIR__, 2) . '/partials/brand-mark.php'; ?>

            <span class="brand__text">

                <span class="brand__title">
                    <?= $layoutEscape($adminBrandTitle) ?>
                </span>

                <span class="brand__subtitle">
                    Administration
                </span>

            </span>

        </a>

        <div class="topbar__actions">

            <nav
                class="nav"
                aria-label="Administration"
            >

                <a
                    href="/admin/orders.php"
                    <?= $adminActiveSection === 'orders'
                        ? 'aria-current="page"'
                        : ''
                    ?>
                >
                    Bestellungen
                </a>

                <a
                    href="/admin/groups.php"
                    <?= $adminActiveSection === 'groups'
                        ? 'aria-current="page"'
                        : ''
                    ?>
                >
                    Gruppen
                </a>

                <a
                    href="/admin/budgets.php"
                    <?= $adminActiveSection === 'budgets'
                        ? 'aria-current="page"'
                        : ''
                    ?>
                >
                    Budgets
                </a>

                <a
                    href="/admin/products.php"
                    <?= $adminActiveSection === 'products'
                        ? 'aria-current="page"'
                        : ''
                    ?>
                >
                    Produkte
                </a>

                <a
                    href="/admin/categories.php"
                    <?= $adminActiveSection === 'categories'
                        ? 'aria-current="page"'
                        : ''
                    ?>
                >
                    Kategorien
                </a>

                <a
                    href="/admin/settings.php"
                    <?= $adminActiveSection === 'settings'
                        ? 'aria-current="page"'
                        : ''
                    ?>
                >
                    Einstellungen
                </a>

            </nav>

            <form
                class="inline-form"
                method="post"
                action="/admin/logout.php"
            >

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= $layoutEscape(
                        $adminLogoutCsrfToken
                    ) ?>"
                >

                <button
                    class="button--secondary button--small"
                    type="submit"
                >
                    Abmelden
                </button>

            </form>

        </div>

    </div>

</header>

<main class="app-container">
