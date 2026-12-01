<?php
//titre
$pageTitle = "Maison Al Jazeera – L'art du parfum";
$page = 'accueil';
$afficherHeader = true;
//contenu
//demarage temporisation
ob_start();
?>
<!-- Familles olfactives-->
        <section class="bloc" id="familles">
            <div class="wrap">
                <div class="entete">
                    <h2 class="titre">Par où commencer&nbsp;?</h2>
                    <p class="entete__texte">Choisissez une famille olfactive. Nous vous montrons les parfums qui lui appartiennent.</p>
                </div>

                <ul class="familles">
                    <!-- Boucle pour afficher chaque famille -->
                    <?php foreach (['florale', 'boisee', 'ambree', 'hesperidee', 'aromatique', 'chypree'] as $cle): ?>
                        <li>
                            <a href="<?= ROOT ?>/parfum/getAllParfums?famille=<?= $cle ?>">
                                <span class="familles__nom"><?= htmlspecialchars($references['familles'][$cle]['nom']) ?></span>
                                <span class="familles__notes"><?= htmlspecialchars($references['familles'][$cle]['notes']) ?></span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </section>

<!-- Parfums mis en avant-->
        <section class="bloc bloc--serre">
            <div class="wrap">
                <div class="entete entete--ligne">
                    <h2 class="titre">Nos parfums</h2>
                    <a class="lien" href="<?= ROOT ?>/parfum/getAllParfums">Tout le catalogue <span aria-hidden="true">→</span></a>
                </div>

                <ul class="produits row row-cols-2 row-cols-xl-4">
                    <!-- Boucle pour afficher chaque parfum -->
                    <?php foreach ($parfums as $carte): ?>
                        <li class="col"><?php include ('views/includes/carte.php'); ?></li>
                    <?php endforeach; ?>
                </ul>
                <p class="fictif">Parfums, marques et prix fictifs, en attendant le catalogue réel.</p>
            </div>
        </section>

<!-- La Maison-->
        <section class="edito">
            <img class="ph--edito" src="<?= ROOT ?>/public/img/site/fleurs-soie.webp" alt="Pivoine et fleurs blanches posées sur des plis de soie ivoire" width="1600" height="1600" loading="lazy" />
            <div class="edito__texte">
                <p class="label">La Maison</p>
                <h2 class="titre">Un refuge pour trouver sa signature.</h2>
                <p>«&nbsp;Al Jazeera&nbsp;» signifie «&nbsp;l'île&nbsp;» en arabe. Nous réunissons des parfums de plusieurs maisons, pour toutes et tous, et les décrivons avec précision&nbsp;: familles, fragrances, contenances et prix.</p>
                <a class="lien" href="<?= ROOT ?>/maison">Découvrir la Maison <span aria-hidden="true">→</span></a>
            </div>
        </section>

<!-- Comment choisir-->
        <section class="bloc">
            <div class="wrap">
                <div class="entete">
                    <h2 class="titre">Les yeux d'abord, puis le nez.</h2>
                </div>
                <ul class="piliers">
                    <li>
                        <h3>Des fiches précises</h3>
                        <p>Marque, famille, type d'eau et fragrances, pour chaque parfum.</p>
                    </li>
                    <li>
                        <h3>Un prix par contenance</h3>
                        <p>Chaque format affiche son prix. Vous comparez d'un coup d'œil.</p>
                    </li>
                    <li>
                        <h3>Des avis réels</h3>
                        <p>Notes et commentaires déposés uniquement par des clients inscrits.</p>
                    </li>
                </ul>
            </div>
        </section>

<?php
//fin tempo et recup contenu
$contenu = ob_get_clean();
//Inclusion du template
include 'views/includes/template.php';
