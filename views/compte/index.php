<?php
//titre
$pageTitle = "Mon compte – Maison Al Jazeera";
$page = 'compte';
//contenu
//demarage temporisation
ob_start();
?>
<!-- Titre-->
        <div class="tete wrap">
            <h1 class="titre tete__titre">Bonjour, <?= htmlspecialchars($user['pseudo']) ?></h1>
            <p class="tete__texte">Vous êtes connecté à votre compte.</p>
        </div>

<!-- Informations du compte-->
        <section class="contact">
            <div class="contact__bloc compte">
                <div class="formulaire">
                    <dl class="details">
                        <div><dt>Identifiant</dt><dd><?= htmlspecialchars($user['login']) ?></dd></div>
                        <div><dt>Pseudo</dt><dd><?= htmlspecialchars($user['pseudo']) ?></dd></div>
                        <div><dt>Type de compte</dt><dd><?= $user['role'] === 'admin' ? 'Administrateur' : 'Client' ?></dd></div>
                    </dl>

                    <a class="btn compte__bouton" href="<?= ROOT ?>/parfum/getAllParfums">Voir les parfums <span aria-hidden="true">→</span></a>

                    <!-- Déconnexion-->
                    <form action="<?= ROOT ?>/compte/deconnexion" method="post">
                        <input type="hidden" name="jeton" value="<?= Session::jeton() ?>">
                        <button class="compte__sortie" type="submit">Se déconnecter</button>
                    </form>
                </div>
            </div>
        </section>

<?php
//fin tempo et recup contenu
$contenu = ob_get_clean();
//Inclusion du template
include 'views/includes/template.php';
