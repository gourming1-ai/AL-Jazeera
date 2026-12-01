<?php
//titre
$pageTitle = "Contact – Maison Al Jazeera";
$page = 'contact';
//contenu
//demarage temporisation
ob_start();
?>
<!-- Titre-->
        <div class="tete wrap">
            <h1 class="titre tete__titre">Contact</h1>
            <p class="tete__texte">Une question sur un parfum ou sur le catalogue&nbsp;? Écrivez-nous.</p>
        </div>

<!-- Formulaire-->
        <section class="contact">
            <div class="contact__bloc">
                <?php if ($envoye): ?>
                    <div class="formulaire contact__merci" role="status">
                        <h2 class="titre">Merci, <?= htmlspecialchars($saisie['nom']) ?>.</h2>
                        <p>Votre message est complet. Ce site est une démonstration&nbsp;: il n'a été ni envoyé ni enregistré.</p>
                        <a class="btn" href="<?= ROOT ?>/parfum/getAllParfums">Voir les parfums <span aria-hidden="true">→</span></a>
                    </div>
                <?php else: ?>
                    <form class="formulaire" action="<?= ROOT ?>/contact/envoyer#formulaire" method="post" id="formulaire" novalidate>
                        <?php if (count($erreurs) > 0): ?>
                            <p class="contact__alerte" role="alert">Vérifiez les champs signalés.</p>
                        <?php endif; ?>

                        <div class="contact__champ">
                            <label class="champ" for="nom">Votre nom</label>
                            <input class="form-control <?= isset($erreurs['nom']) ? 'is-invalid' : '' ?>" type="text" id="nom" name="nom" maxlength="100" autocomplete="name" value="<?= htmlspecialchars($saisie['nom']) ?>" required>
                            <?php if (isset($erreurs['nom'])): ?><div class="invalid-feedback"><?= $erreurs['nom'] ?></div><?php endif; ?>
                        </div>

                        <div class="contact__champ">
                            <label class="champ" for="email">Votre adresse e-mail</label>
                            <input class="form-control <?= isset($erreurs['email']) ? 'is-invalid' : '' ?>" type="email" id="email" name="email" autocomplete="email" value="<?= htmlspecialchars($saisie['email']) ?>" required>
                            <?php if (isset($erreurs['email'])): ?><div class="invalid-feedback"><?= $erreurs['email'] ?></div><?php endif; ?>
                        </div>

                        <div class="contact__champ">
                            <label class="champ" for="message">Votre message</label>
                            <textarea class="form-control <?= isset($erreurs['message']) ? 'is-invalid' : '' ?>" id="message" name="message" rows="6" maxlength="2000" required><?= htmlspecialchars($saisie['message']) ?></textarea>
                            <?php if (isset($erreurs['message'])): ?><div class="invalid-feedback"><?= $erreurs['message'] ?></div><?php endif; ?>
                        </div>

                        <p class="formulaire__regle">Site de démonstration&nbsp;: aucun message n'est envoyé ni enregistré.</p>
                        <button class="btn" type="submit">Envoyer <span aria-hidden="true">→</span></button>
                    </form>
                <?php endif; ?>
            </div>
        </section>

<?php
//fin tempo et recup contenu
$contenu = ob_get_clean();
//Inclusion du template
include 'views/includes/template.php';
