<?php
// Définir titre de la page
$titrePage = "Page accueil";

//Gestion du contenu
// Démarrage de la temporisation
ob_start();
?>
<h2>Bienvenue sur mon site !!! Ouf cela fonctionne </h2>
<?php
// Récupération du contenu généré par la vue
$contenu = ob_get_clean();

// Inclusion du template
include 'views/includes/template.php';