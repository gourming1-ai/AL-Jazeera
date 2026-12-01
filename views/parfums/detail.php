<?php
//titre
$pageTitle = $parfum['nom'] . ", " . $parfum['nomMarque'] . " – Maison Al Jazeera";
$page = 'parfums';

$noteAffichee = $moyenne === null ? null : number_format($moyenne, 1, ',', '');
$nbAvis = count($avis);
$mois = ['janvier', 'février', 'mars', 'avril', 'mai', 'juin',
         'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'];
//contenu
//demarage temporisation
ob_start();
?>
        <!-- Fil d'Ariane-->
        <nav class="wrap fil" aria-label="Fil d'Ariane">
            <ol>
                <li><a href="<?= ROOT ?>">Accueil</a></li>
                <li><a href="<?= ROOT ?>/parfum/getAllParfums">Parfums</a></li>
                <li aria-current="page"><?= htmlspecialchars($parfum['nom']) ?></li>
            </ol>
        </nav>

        <!-- Fiche parfum-->
        <article class="fiche">
            <div class="fiche__visuel">
                <?php if ($parfum['photo']): ?>
                    <img class="ph--fiche" src="<?= ROOT ?>/public/img/<?= htmlspecialchars($parfum['photo']) ?>" alt="Flacon de <?= htmlspecialchars($parfum['nom']) ?>" />
                <?php else: ?>
                    <div class="ph ph--fiche" role="img" aria-label="Photo du flacon">
                        <span>Photo du flacon<small>Flacon seul, centré, sur fond clair uni · format vertical</small></span>
                    </div>
                <?php endif; ?>
            </div>

            <div class="fiche__infos">
                <p class="label"><a href="<?= ROOT ?>/parfum/getAllParfums?marque=<?= $parfum['marque'] ?>"><?= htmlspecialchars($parfum['nomMarque']) ?></a></p>
                <h1 class="fiche__nom"><?= htmlspecialchars($parfum['nom']) ?></h1>
                <p class="fiche__type"><?= htmlspecialchars($parfum['nomEau']) ?> · <a href="<?= ROOT ?>/parfum/getAllParfums?famille=<?= $parfum['famille'] ?>"><?= htmlspecialchars($parfum['nomFamille']) ?></a></p>
                <p class="fiche__note">
                    <?php if ($noteAffichee === null): ?>
                        Aucun avis pour l'instant.
                    <?php else: ?>
                        <strong><?= $noteAffichee ?></strong> sur 5
                        <a href="#avis"><?= $nbAvis > 1 ? "Lire les $nbAvis avis" : "Lire l'avis" ?></a>
                    <?php endif; ?>
                </p>

                <section class="partie">
                    <h2 class="partie__titre">Contenances et prix</h2>
                    <table class="prix">
                        <thead class="visually-hidden"><tr><th scope="col">Contenance</th><th scope="col">Prix</th></tr></thead>
                        <tbody>
                            <?php foreach ($parfum['prix'] as $ml => $montant): ?>
                                <tr><th scope="row"><?= $ml ?> ml</th><td><?= number_format($montant, 2, ',', ' ') ?>&nbsp;€</td></tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </section>

                <section class="partie">
                    <h2 class="partie__titre">Fragrances</h2>
                    <ul class="fragrances">
                        <?php foreach ($parfum['fragrances'] as $cle => $libelle): ?>
                            <li><a href="<?= ROOT ?>/parfum/getAllParfums?fragrance=<?= $cle ?>"><?= htmlspecialchars($libelle) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </section>

                <section class="partie">
                    <h2 class="partie__titre">En détail</h2>
                    <dl class="details">
                        <div><dt>Marque</dt><dd><?= htmlspecialchars($parfum['nomMarque']) ?></dd></div>
                        <div><dt>Famille olfactive</dt><dd><?= htmlspecialchars($parfum['nomFamille']) ?></dd></div>
                        <div><dt>Type d'eau</dt><dd><?= htmlspecialchars($parfum['nomEau']) ?></dd></div>
                    </dl>
                </section>

                <a class="btn btn--large" href="#avis">Donner mon avis <span aria-hidden="true">↓</span></a>
                <p class="fiche__fictif">Parfum, marque, prix et avis fictifs.</p>
            </div>
        </article>

        <!-- Avis des clients-->
        <section class="avis" id="avis">
            <div class="wrap avis__grille">
                <div class="avis__resume">
                    <h2 class="titre">Les avis</h2>
                    <?php if ($noteAffichee === null): ?>
                        <p class="avis__total">Aucun avis pour l'instant.</p>
                    <?php else: ?>
                        <p class="avis__moyenne"><?= $noteAffichee ?><span>/ 5</span></p>
                        <p class="avis__total">Moyenne de <?= $nbAvis ?> avis de clients inscrits.</p>
                    <?php endif; ?>
                </div>

                <div>
                    <?php if ($nbAvis > 0): ?>
                        <ul class="avis__liste">
                            <!-- Boucle pour afficher chaque avis -->
                            <?php foreach ($avis as $unAvis): ?>
                                <?php $date = strtotime($unAvis['dateAvis']); ?>
                                <li>
                                    <div class="avis__tete">
                                        <span class="avis__auteur"><?= htmlspecialchars($unAvis['pseudo']) ?></span>
                                        <time datetime="<?= date('Y-m-d', $date) ?>"><?= date('j', $date) . ' ' . $mois[date('n', $date) - 1] . ' ' . date('Y', $date) ?></time>
                                        <span class="avis__valeur"><?= (int) $unAvis['note'] ?> / 5</span>
                                    </div>
                                    <p><?= htmlspecialchars($unAvis['commentaire']) ?></p>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>

                    <?php if ($user): ?>
                        <div class="connexion">
                            <p>Vous êtes connecté en tant que <?= htmlspecialchars($user['pseudo']) ?>. Le dépôt d'avis sera bientôt disponible.</p>
                            <div class="liens liens--gauche">
                                <a class="lien" href="<?= ROOT ?>/compte">Mon compte <span aria-hidden="true">→</span></a>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="connexion">
                            <p>Connectez-vous pour donner votre avis. Vous reviendrez ensuite sur cette page.</p>
                            <div class="liens liens--gauche">
                                <a class="btn" href="<?= ROOT ?>/compte/connexion?retour=parfum/getParfumById/<?= $parfum['idParfum'] ?>">Se connecter <span aria-hidden="true">→</span></a>
                                <a class="lien" href="<?= ROOT ?>/compte/inscription?retour=parfum/getParfumById/<?= $parfum['idParfum'] ?>">Créer un compte <span aria-hidden="true">→</span></a>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <!-- Parfums de la même famille-->
        <?php if (count($parfumsFamille) > 0): ?>
            <section class="bloc">
                <div class="wrap">
                    <div class="entete entete--ligne">
                        <h2 class="titre">Dans la même famille</h2>
                        <a class="lien" href="<?= ROOT ?>/parfum/getAllParfums?famille=<?= $parfum['famille'] ?>">Voir toute la famille <span aria-hidden="true">→</span></a>
                    </div>
                    <ul class="produits row row-cols-2 row-cols-xl-4">
                        <?php foreach ($parfumsFamille as $carte): ?>
                            <li class="col"><?php include ('views/includes/carte.php'); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </section>
        <?php endif; ?>

<?php
//fin tempo et recup contenu
$contenu = ob_get_clean();
//Inclusion du template
include 'views/includes/template.php';
