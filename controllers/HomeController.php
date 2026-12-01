<?php
class HomeController
{
    public function index()
    {
        // instanciation de la classe Parfum
        $parfumModel = new Parfum();
        // récupération des listes de référence (familles olfactives)
        $references = $parfumModel->getReferences();
        // les 4 premiers parfums sont mis en avant
        $parfums = array_slice($parfumModel->getAllParfums(), 0, 4);
        // affichage de l'accueil
        require_once 'views/home/index.php';
    }
}
