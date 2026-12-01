<?php
$titrePage = "liste des annonces d'appartements";

ob_start();
?>
<section class="py-5">
            <div class="container px-4 px-lg-5 mt-5">
                <div class="row gx-4 gx-lg-5 row-cols-2 row-cols-md-3 row-cols-xl-4 justify-content-center">
                    <!-- Boucle pour afficher chaque annonce -->
                     <?php foreach ($annonces as $annonce): ?>

                    <div class="col mb-5">
                        <div class="card h-100">
                            <!-- Image Annonce-->
                            <img class="card-img-top" src="<?= ROOT?>/public/img/<?=$annonce['image']?>" alt="Annonce" />
                            <!-- Détails de l'annonce -->
                            <div class="card-body p-4">
                                <div class="text-center">
                                    <!-- titre de l'annonce -->
                                    <h5 class="fw-bolder"><?=$annonce['titre']?></h5>
                                    <?=$annonce['nbPieces']?> pièces
                                    <br>
                                    <?=$annonce['tarifMois']?> €
                                    
                                </div>
                            </div>
                            <!-- actions annonce -->
                            <div class="card-footer p-4 pt-0 border-top-0 bg-transparent">
                                <div class="text-center"><a class="btn btn-outline-dark mt-auto" href="<?= ROOT?>/annonce/getAnnonceById/<?=$annonce['id']?>">Détails annonce</a></div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

<?php
// Récupération du contenu généré par la vue
$contenu = ob_get_clean();

// Inclusion du template
include 'views/includes/template.php';