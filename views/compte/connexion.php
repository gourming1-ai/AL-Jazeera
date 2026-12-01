<?php
//titre
$pageTitle = "Se connecter – Maison Al Jazeera";
$page = 'compte';
//contenu
//demarage temporisation
ob_start();
?>
<!-- Titre-->
        <div class="tete wrap">
            <h1 class="titre tete__titre">Se connecter</h1>
            <p class="tete__texte">Connectez-vous pour donner votre avis sur les parfums.</p>
        </div>

<!-- Formulaire de connexion-->
        <section class="contact">
            <div class="contact__bloc compte">
                <form class="formulaire" action="<?= ROOT ?>/compte/connexion" method="post">
                    <?php if (isset($erreurs['formulaire'])): ?>
                        <p class="contact__alerte" role="alert"><?= $erreurs['formulaire'] ?></p>
                    <?php elseif (isset($_GET['deconnecte'])): ?>
                        <p class="compte__info" role="status">Vous êtes déconnecté.</p>
                    <?php endif; ?>

                    <input type="hidden" name="jeton" value="<?= Session::jeton() ?>">
                    <input type="hidden" name="retour" value="<?= htmlspecialchars($retour) ?>">

                    <div class="contact__champ">
                        <label class="champ" for="login">Identifiant</label>
                        <input class="form-control" type="text" id="login" name="login" maxlength="100" autocomplete="username" value="<?= htmlspecialchars($saisie['login']) ?>" required>
                    </div>

                    <div class="contact__champ">
                        <label class="champ" for="pwd">Mot de passe</label>
                        <input class="form-control" type="password" id="pwd" name="pwd" autocomplete="current-password" required>
                    </div>

                    <button class="btn compte__bouton" type="submit">Se connecter <span aria-hidden="true">→</span></button>
                </form>

                <p class="compte__lien">Pas encore de compte&nbsp;?
                    <a href="<?= ROOT ?>/compte/inscription<?= $retour !== '' ? '?retour=' . urlencode($retour) : '' ?>">Créer un compte</a>
                </p>
            </div>
        </section>

<?php
//fin tempo et recup contenu
$contenu = ob_get_clean();
//Inclusion du template
include 'views/includes/template.php';
