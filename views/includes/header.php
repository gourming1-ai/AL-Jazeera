<?php if (!empty($afficherHeader)): ?>
<!-- Header : le visuel est en fond, derrière le texte-->
<header class="hero">
    <img class="ph--hero" src="<?= ROOT ?>/public/img/site/accueil.webp" alt="" width="2880" height="1236" fetchpriority="high" />
    <div class="hero__text">
        <h1 class="hero__titre">Plus qu'un parfum,<br>une signature.</h1>
        <p class="hero__sous">L'art du parfum, une émotion intemporelle.</p>
        <div class="liens">
            <a class="btn" href="<?= ROOT ?>/parfum/getAllParfums">Découvrir les parfums <span aria-hidden="true">→</span></a>
            <a class="lien" href="#familles">Trouver ma famille olfactive <span aria-hidden="true">→</span></a>
        </div>
    </div>
</header>
<?php endif; ?>
