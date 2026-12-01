<?php
class TestController{
    public function index(){
        // Test de la BDD
        // Pour instancier la classe Database et obtenir
        // la connexion PDO, on a besoin d'inclure le 
        // fichier Database.php
        // Ici on va utiliser Autoload.php pour charger automatiquement les classes fichiers déjà écrites
        // dans /core et déjà incluses dans index.php

        $database = Database::getInstance();
        $cnx = $database->getConnexion();
        if ($cnx) {
            echo "Connexion à la base de données réussie !";
        } else {
            echo "Échec de la connexion à la base de données.";
        }
    }
}