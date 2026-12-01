<!-- Footer -->
<footer class="footer">
            <div class="wrap">
                <div class="footer__haut">
                    <a class="wordmark wordmark--footer" href="<?= ROOT ?>">
                        <img class="monogramme" src="<?= ROOT ?>/public/img/site/monogramme-aj.svg" alt="" width="38" height="34" />
                        <span class="wordmark__txt">Maison Al Jazeera</span>
                    </a>
                    <nav class="footer__cols" aria-label="Pied de page">
                        <div>
                            <h2>Catalogue</h2>
                            <a href="<?= ROOT ?>/parfum/getAllParfums">Tous les parfums</a>
                            <a href="<?= ROOT ?>/parfum/getAllParfums">Par famille</a>
                            <a href="<?= ROOT ?>/parfum/getAllParfums">Par marque</a>
                        </div>
                        <div>
                            <h2>La Maison</h2>
                            <a href="<?= ROOT ?>/maison">Notre histoire</a>
                            <a href="<?= ROOT ?>/contact">Contact</a>
                        </div>
                        <div>
                            <h2>Mon compte</h2>
                            <?php if (Session::utilisateur()): ?>
                                <a href="<?= ROOT ?>/compte">Voir mon compte</a>
                            <?php else: ?>
                                <a href="<?= ROOT ?>/compte/connexion">Se connecter</a>
                                <a href="<?= ROOT ?>/compte/inscription">Créer un compte</a>
                            <?php endif; ?>
                        </div>
                    </nav>
                </div>
                <p class="footer__bas">Maison Al Jazeera est une entreprise fictive. Projet d'étude.</p>
            </div>
        </footer>
        <!-- Notre JavaScript-->
        <script src="<?=ROOT?>/public/js/scripts.js"></script>
    </body>
</html>
