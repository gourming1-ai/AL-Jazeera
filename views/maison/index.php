<?php
//titre
$pageTitle = "La Maison – Maison Al Jazeera";
$page = 'maison';
//contenu
//demarage temporisation
ob_start();
?>
<!-- Titre-->
        <div class="tete wrap">
            <h1 class="titre tete__titre">La Maison</h1>
            <p class="tete__texte">L'art du parfum, une émotion intemporelle.</p>
        </div>

        <img class="ph--large" src="<?= ROOT ?>/public/img/site/la-maison.webp" alt="Table en marbre blanc drapée d'un voile de soie, avec un bouquet de fleurs blanches" width="2560" height="1097" />

<!-- Contexte-->
        <section class="bloc">
            <div class="wrap duo">
                <h2 class="titre">Choisir un parfum est difficile.</h2>
                <div class="duo__texte">
                    <p>L'offre est vaste, les noms sont opaques et l'on ne peut pas le sentir à l'écran.</p>
                    <p>Maison Al Jazeera réunit les parfums de plusieurs marques dans un catalogue clair, classé par famille olfactive, par fragrance, par type d'eau et par contenance.</p>
                </div>
            </div>
        </section>

<!-- Philosophie-->
        <section class="citation">
            <div class="wrap">
                <p class="label">Notre philosophie</p>
                <p class="citation__texte">Le parfum est une signature personnelle.</p>
                <p class="citation__suite">Il se choisit avec les yeux d'abord, grâce à des fiches précises, puis avec le nez, grâce aux notes décrites et aux avis d'autres clients.</p>
            </div>
        </section>

<!-- Valeurs-->
        <section class="bloc">
            <div class="wrap">
                <div class="entete">
                    <h2 class="titre">Nos valeurs</h2>
                </div>
                <ul class="piliers piliers--quatre">
                    <li>
                        <h3>Élégance intemporelle</h3>
                        <p>Une présentation sobre et raffinée, sans effet de mode.</p>
                    </li>
                    <li>
                        <h3>Mixité</h3>
                        <p>Des parfums pour toutes et tous, sans cloison de genre.</p>
                    </li>
                    <li>
                        <h3>Clarté</h3>
                        <p>Des fiches complètes et des prix lisibles par contenance.</p>
                    </li>
                    <li>
                        <h3>Authenticité</h3>
                        <p>Des avis réels, déposés par des utilisateurs inscrits.</p>
                    </li>
                </ul>
            </div>
        </section>

<!-- Le nom-->
        <section class="edito">
            <div class="edito__mono">
                <img src="<?= ROOT ?>/public/img/site/monogramme-aj.svg" alt="Monogramme AJ de la Maison Al Jazeera, tracé en or" width="1035" height="925" />
            </div>
            <div class="edito__texte">
                <p class="label">Notre nom</p>
                <h2 class="titre">«&nbsp;L'île&nbsp;», un lieu à part.</h2>
                <p>«&nbsp;Al Jazeera&nbsp;» signifie «&nbsp;l'île&nbsp;» en arabe. La maison se veut un refuge, où l'on prend le temps de trouver sa signature olfactive.</p>
            </div>
        </section>

<!-- Mission-->
        <section class="bloc">
            <div class="wrap entete">
                <p class="label">Notre mission</p>
                <h2 class="titre mission">Aider chacun à trouver le parfum qui lui ressemble.</h2>
                <p class="entete__texte">En rendant l'offre claire, comparable et accessible.</p>
                <p class="mt-4"><a class="btn" href="<?= ROOT ?>/parfum/getAllParfums">Découvrir les parfums <span aria-hidden="true">→</span></a></p>
            </div>
        </section>

<?php
//fin tempo et recup contenu
$contenu = ob_get_clean();
//Inclusion du template
include 'views/includes/template.php';
