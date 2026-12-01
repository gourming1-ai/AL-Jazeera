<!-- Formulaire d'avis d'un client connecté (traitement à écrire, avec un jeton CSRF)-->
<form class="formulaire" action="<?= ROOT ?>/parfum/ajouterAvis/<?= $parfum['idParfum'] ?>" method="post">
    <fieldset>
        <legend>Votre note</legend>
        <div class="notes">
            <?php for ($note = 1; $note <= 5; $note++): ?>
                <label><input type="radio" name="note" value="<?= $note ?>" required><span><?= $note ?></span></label>
            <?php endfor; ?>
        </div>
    </fieldset>
    <label class="champ" for="commentaire">Votre commentaire <small>(facultatif)</small></label>
    <textarea class="form-control" id="commentaire" name="commentaire" rows="4"></textarea>
    <p class="formulaire__regle">Un seul avis par parfum.</p>
    <button class="btn" type="submit">Publier mon avis <span aria-hidden="true">→</span></button>
</form>
