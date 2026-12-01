<?php if (!empty($afficherHeader)): ?>
<!-- Header : le visuel est en fond, derrière le texte-->
<header class="hero">
    <div class="ph ph--hero" role="img" aria-label="Visuel principal">
        <span>Visuel principal (image de fond)<small>Flacon en bas du cadre sur marbre blanc, voile de soie, fleurs blanches · haut de l'image clair et dégagé</small></span>
    </div>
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
