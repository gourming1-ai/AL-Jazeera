<?php
//titre
$pageTitle = "Créer un compte – Maison Al Jazeera";
$page = 'compte';
// champs du formulaire : nom => [libellé, type, saisie automatique]
$champs = [
    'login' => ['Identifiant', 'text', 'username'],
    'pseudo' => ['Pseudo (affiché sur vos avis)', 'text', 'nickname'],
    'pwd' => ['Mot de passe (8 caractères minimum)', 'password', 'new-password'],
    'confirmation' => ['Confirmez le mot de passe', 'password', 'new-password'],
];
//contenu
//demarage temporisation
ob_start();
?>
<!-- Titre-->
        <div class="tete wrap">
            <h1 class="titre tete__titre">Créer un compte</h1>
            <p class="tete__texte">Un compte suffit pour noter et commenter les parfums.</p>
        </div>

<!-- Formulaire d'inscription-->
        <section class="contact">
            <div class="contact__bloc compte">
                <form class="formulaire" action="<?= ROOT ?>/compte/inscription" method="post" novalidate>
                    <?php if (count($erreurs) > 0): ?>
                        <p class="contact__alerte" role="alert"><?= $erreurs['formulaire'] ?? 'Vérifiez les champs signalés.' ?></p>
                    <?php endif; ?>

                    <input type="hidden" name="jeton" value="<?= Session::jeton() ?>">
                    <input type="hidden" name="retour" value="<?= htmlspecialchars($retour) ?>">

                    <?php foreach ($champs as $nom => [$libelle, $type, $auto]): ?>
                        <div class="contact__champ">
                            <label class="champ" for="<?= $nom ?>"><?= $libelle ?></label>
                            <!-- un mot de passe n'est jamais réaffiché-->
                            <input class="form-control <?= isset($erreurs[$nom]) ? 'is-invalid' : '' ?>" type="<?= $type ?>" id="<?= $nom ?>" name="<?= $nom ?>" autocomplete="<?= $auto ?>" value="<?= $type === 'text' ? htmlspecialchars($saisie[$nom]) : '' ?>" required>
                            <?php if (isset($erreurs[$nom])): ?><div class="invalid-feedback"><?= $erreurs[$nom] ?></div><?php endif; ?>
                        </div>
                    <?php endforeach; ?>

                    <button class="btn compte__bouton" type="submit">Créer mon compte <span aria-hidden="true">→</span></button>
                </form>

                <p class="compte__lien">Déjà inscrit&nbsp;?
                    <a href="<?= ROOT ?>/compte/connexion<?= $retour !== '' ? '?retour=' . urlencode($retour) : '' ?>">Se connecter</a>
                </p>
            </div>
        </section>

<?php
//fin tempo et recup contenu
$contenu = ob_get_clean();
//Inclusion du template
include 'views/includes/template.php';
