<?php
class AnnonceController {
    public function index()
    {
        echo "Action par défaut (index) du contrôleur AnnonceController"."<br>";
       
        }


    public function getAllAnnonces(){
        // Instanciation du modèle Annonce
        $annonceModel = new Annonce();
        // Récupération de toutes les annonces
        $annonces = $annonceModel->getAllAnnonces();
        // Affichage des annonces avec var_dump pour le test
      
        require_once 'views/annonces/index.php';
    }

    public function getAnnonceById($id){
        // Instanciation du modèle Annonce
        $annonceModel = new Annonce();
        // Récupération de l'annonce par son ID
        $annonce = $annonceModel->getAnnonceById($id);
        // Affichage de l'annonce avec var_dump pour le test
        
        require_once 'views/annonces/details.php';
    }

}