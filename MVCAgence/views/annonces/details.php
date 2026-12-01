<?php
$titrePage = "Détails de l'annonce";

ob_start();

?>

 <section class="py-5">
            <div class="container px-4 px-lg-5 my-5">
                <div class="row gx-4 gx-lg-5 align-items-center">
                    <div class="col-md-6"><img class="card-img-top mb-5 mb-md-0" src="<?= ROOT?>/public/img/<?= $annonce['image'] ?>" alt="Image de l'annonce" /></div>
                        
                        
                        <h1 class="display-5 fw-bolder" <?= $annonce['nbPlaces'] ?>>places</h1>
                        <div class="fs-5 mb-5">
                            
                            <span><?= $annonce['tarifMois'] ?? 'Tarif non disponible' ?>euro</span>
                        </div>
                        <p class="lead"><?= $annonce['description'] ?></p>
                        
                            
            
                            
                        
                    </div>
                </div>
            </div>
        </section>

<?php
// Récupération du contenu généré par la vue
$contenu = ob_get_clean();

// Inclusion du template
include 'views/includes/template.php';