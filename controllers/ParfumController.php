<?php
class ParfumController
{
    public function index()
    {
        // par défaut on affiche la liste des parfums
        $this->getAllParfums();
    }

    // CU1 à CU3 : liste, filtres, tri et recherche
    public function getAllParfums()
    {
        // instanciation de la classe Parfum
        $parfumModel = new Parfum();
        // récupérer tous les parfums et les listes des filtres
        $parfums = $parfumModel->getAllParfums();
        $references = $parfumModel->getReferences();
        // affichage de la liste
        require_once "views/parfums/index.php";
    }

    // CU4 : fiche d'un parfum
    public function getParfumById($id)
    {
        // instanciation de la classe Parfum
        $parfumModel = new Parfum();
        // récupération du parfum par son ID
        $parfum = $parfumModel->getParfumById($id);
        if (!$parfum) {
            http_response_code(404);
            echo "Erreur 404 - Parfum introuvable.";
            return;
        }
        // récupération des avis et des parfums de la même famille
        $avis = $parfumModel->getAvisByParfum($id);
        $parfumsFamille = $parfumModel->getParfumsByFamille($parfum['famille'], $parfum['idParfum']);
        // note moyenne
        $moyenne = null;
        if (count($avis) > 0) {
            $moyenne = array_sum(array_column($avis, 'note')) / count($avis);
        }
        // utilisateur connecté (null pour un visiteur)
        $user = Session::utilisateur();
        // affichage de la fiche
        require_once "views/parfums/detail.php";
    }
}
