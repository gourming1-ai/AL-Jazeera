<?php
// Définition du titre de la page
$pageTitle = "Parfums – Maison Al Jazeera";
$page = 'parfums';

// Les cinq groupes de filtres : titre, valeurs, ouvert au départ
$nomsFamilles = [];
foreach ($references['familles'] as $cle => $famille) {
    $nomsFamilles[$cle] = $famille['nom'];
}
$nomsContenances = [];
foreach ($references['contenances'] as $ml) {
    $nomsContenances[$ml] = $ml . ' ml';
}
$groupes = [
    'famille' => ['Famille olfactive', $nomsFamilles, true],
    'marque' => ['Marque', $references['marques'], true],
    'eau' => ["Type d'eau", $references['eaux'], false],
    'fragrance' => ['Fragrance', $references['fragrances'], false],
    'contenance' => ['Contenance', $nomsContenances, false],
];

// Démarrage de la temporisation de sortie
ob_start();
?>
        <!-- Titre et recherche-->
        <div class="tete wrap">
            <h1 class="titre tete__titre">Les parfums</h1>
            <p class="tete__texte">Filtrez par marque, famille olfactive, type d'eau, fragrance ou contenance.</p>
            <div class="recherche">
                <label class="visually-hidden" for="q">Rechercher un parfum par son nom</label>
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.5" cy="10.5" r="6"/><path d="M15 15l5 5"/></svg>
                <input id="q" name="q" type="search" form="filtres" placeholder="Rechercher un parfum par son nom" autocomplete="off">
            </div>
        </div>

        <!-- Nombre de résultats et tri-->
        <div class="barre">
            <div class="wrap barre__inner">
                <button class="barre__filtrer" type="button" id="ouvrir" aria-controls="panneau" aria-expanded="false">Filtrer <span id="nb-filtres"></span></button>
                <p class="barre__compte" id="compte" role="status"><?= count($parfums) ?> parfums</p>
                <label class="tri">Trier par
                    <select id="tri" name="tri" form="filtres">
                        <option value="nom">Nom, A à Z</option>
                        <option value="prix-asc">Prix croissant</option>
                        <option value="prix-desc">Prix décroissant</option>
                    </select>
                </label>
            </div>
        </div>

        <div class="wrap catalogue">
            <!-- Filtres-->
            <aside class="panneau" id="panneau" aria-label="Filtres">
                <div class="panneau__tete">
                    <h2>Filtres</h2>
                    <button type="button" id="fermer">Fermer</button>
                </div>

                <form id="filtres" action="<?= ROOT ?>/parfum/getAllParfums" method="get">
                    <?php foreach ($groupes as $champ => [$titreGroupe, $valeurs, $ouvert]): ?>
                        <details class="groupe" <?= $ouvert ? 'open' : '' ?>>
                            <summary><?= htmlspecialchars($titreGroupe) ?></summary>
                            <?php foreach ($valeurs as $valeur => $libelle): ?>
                                <label><input type="checkbox" name="<?= $champ ?>[]" value="<?= htmlspecialchars($valeur) ?>"><span><?= htmlspecialchars($libelle) ?></span><small></small></label>
                            <?php endforeach; ?>
                        </details>
                    <?php endforeach; ?>
                </form>

                <div class="panneau__pied">
                    <button class="btn" type="button" id="voir">Voir les parfums</button>
                </div>
            </aside>

            <!-- Résultats-->
            <section class="resultats" id="resultats" aria-label="Résultats">
                <div class="actifs" id="actifs"></div>

                <ul class="produits row row-cols-2 row-cols-xl-3" id="liste">
                    <!-- Boucle pour afficher chaque parfum -->
                    <?php foreach ($parfums as $carte): ?>
                        <li class="col"
                            data-famille="<?= $carte['famille'] ?>"
                            data-marque="<?= $carte['marque'] ?>"
                            data-eau="<?= $carte['eau'] ?>"
                            data-fragrance="<?= implode(' ', array_keys($carte['fragrances'])) ?>"
                            data-contenance="<?= implode(' ', array_keys($carte['prix'])) ?>"
                            data-prix="<?= $carte['prixMin'] ?>">
                            <?php include ('views/includes/carte.php'); ?>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <div class="vide" id="vide" hidden>
                    <p class="vide__titre">Aucun parfum ne correspond.</p>
                    <p>Retirez un filtre ou modifiez votre recherche.</p>
                    <button class="btn" type="button" data-effacer>Tout effacer</button>
                </div>

                <nav class="pages" id="pages" aria-label="Pagination"></nav>
                <p class="fictif">Parfums, marques et prix fictifs, en attendant le catalogue réel.</p>
            </section>
        </div>

<?php
// Récupération du contenu généré par la vue
$contenu = ob_get_clean();
// Inclusion du template principal
include ('views/includes/template.php');
