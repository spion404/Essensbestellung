<header class="topbar">
    <div class="topbar__inner">
        <a class="brand" href="/group/">
            <?php require dirname(__DIR__) . '/partials/brand-mark.php'; ?>
            <span class="brand__text">
                <span class="brand__title"><?= $escape($settings['camp_name']) ?></span>
                <span class="brand__subtitle">Gruppenbestellung</span>
            </span>
        </a>
        <div class="topbar__actions">
            <nav class="nav" aria-label="Gruppenbereich">
                <a href="/group/"<?= $groupPage === 'index' ? ' aria-current="page"' : '' ?>>Bestellungen</a>
                <a href="/group/help.php"<?php if ($groupPage === 'help'): ?>
                    aria-current="page"
                <?php elseif ($groupPage === 'order'): ?>
                    target="_blank" rel="noopener" aria-label="Hilfe (neuer Tab)"
                <?php endif; ?>>Hilfe<?= $groupPage === 'order' ? ' ↗' : '' ?></a>
            </nav>
            <span class="topbar__identity">Angemeldet als <strong><?= $escape($group['name']) ?></strong></span>
            <form class="inline-form" method="post" action="/group/logout.php">
                <input type="hidden" name="csrf_token" value="<?= $escape($csrfToken) ?>">
                <button class="button--secondary button--small" type="submit">Abmelden</button>
            </form>
        </div>
    </div>
</header>
