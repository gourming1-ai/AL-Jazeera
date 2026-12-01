<?php
class TestController
{
    public function index()
    {
        //test de bdd
        //pour instancier la classe database et obtenir la connexion PDO
        //on a besoin d'inclure le fichier Database.php
        //on va utiliser le fichier autoload.php pour charger automatiquement les classes
        //fichier déjà écrit dans core et inclus dans index.php
        $database = Database::getInstance();
        $cnx = $database->getConnection();
        if($cnx){
            echo "Connexion à la base de données réussie !";
        } else {
            echo "Erreur de connexion à la base de données.";
        }
    }
}
