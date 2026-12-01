<?php
// page active : "accueil", "parfums", "maison", "contact" ou "compte"
$page = $page ?? '';
$compte = Session::utilisateur();
?>
<body>
    <a class="skip" href="#contenu">Aller au contenu</a>
    <!-- Navigation-->
    <div class="header">
        <div class="header__inner">
            <!-- Menu mobile-->
            <details class="burger">
                <summary aria-label="Menu"><span></span><span></span></summary>
                <nav class="burger__panel" aria-label="Navigation mobile">
                    <a href="<?= ROOT ?>" <?= $page == 'accueil' ? 'aria-current="page"' : '' ?>>Accueil</a>
                    <a href="<?= ROOT ?>/parfum/getAllParfums" <?= $page == 'parfums' ? 'aria-current="page"' : '' ?>>Parfums</a>
                    <a href="<?= ROOT ?>/maison" <?= $page == 'maison' ? 'aria-current="page"' : '' ?>>La Maison</a>
                    <a href="<?= ROOT ?>/contact" <?= $page == 'contact' ? 'aria-current="page"' : '' ?>>Contact</a>
                </nav>
            </details>

            <nav class="nav" aria-label="Navigation principale">
                <a href="<?= ROOT ?>" <?= $page == 'accueil' ? 'aria-current="page"' : '' ?>>Accueil</a>
                <a href="<?= ROOT ?>/parfum/getAllParfums" <?= $page == 'parfums' ? 'aria-current="page"' : '' ?>>Parfums</a>
                <a href="<?= ROOT ?>/maison" <?= $page == 'maison' ? 'aria-current="page"' : '' ?>>La Maison</a>
                <a href="<?= ROOT ?>/contact" <?= $page == 'contact' ? 'aria-current="page"' : '' ?>>Contact</a>
            </nav>

            <a class="wordmark" href="<?= ROOT ?>" aria-label="Maison Al Jazeera, accueil">
                <img class="monogramme" src="<?= ROOT ?>/public/img/site/monogramme-aj.svg" alt="" width="38" height="34" />
                <span class="wordmark__txt">Maison Al Jazeera</span>
            </a>

            <div class="tools">
                <a class="tool" href="<?= ROOT ?>/parfum/getAllParfums#q" aria-label="Rechercher un parfum">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6"/><path d="M15 15l5 5"/></svg>
                    <span class="tool__label">Rechercher</span>
                </a>
                <a class="tool" href="<?= ROOT ?>/compte" aria-label="<?= $compte ? 'Mon compte' : 'Se connecter' ?>">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8.5" r="3.6"/><path d="M5 20c1.2-3.4 3.9-5.1 7-5.1s5.8 1.7 7 5.1"/></svg>
                    <span class="tool__label tool__pseudo"><?= $compte ? htmlspecialchars($compte['pseudo']) : 'Compte' ?></span>
                </a>
            </div>
        </div>
    </div>
