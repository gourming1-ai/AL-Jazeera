<!-- Carte d'un parfum (variable attendue : $carte)-->
<a class="produit" href="<?= ROOT ?>/parfum/getParfumById/<?= $carte['idParfum'] ?>">
    <?php if ($carte['photo']): ?>
        <img class="ph--produit" src="<?= ROOT ?>/public/img/<?= htmlspecialchars($carte['photo']) ?>" alt="" />
    <?php else: ?>
        <span class="ph ph--produit" role="img" aria-label="Photo du flacon">Photo du flacon</span>
    <?php endif; ?>
    <span class="produit__marque"><?= htmlspecialchars($carte['nomMarque']) ?></span>
    <span class="produit__nom"><?= htmlspecialchars($carte['nom']) ?></span>
    <span class="produit__meta"><?= htmlspecialchars($carte['nomEau']) ?> · <?= htmlspecialchars($carte['nomFamille']) ?></span>
    <span class="produit__prix">À partir de <?= number_format($carte['prixMin'], 0, ',', ' ') ?>&nbsp;€</span>
</a>
