<?php
class Database{
    private static $instance;
    private $connexion;

    // Méthode pour obtenir l'instance unique de la classe Database
    private function __construct($host, $dbname, $username, $password){
        try{
            $this->connexion = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
            $this->connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $ex){
            die("Erreur de connexion à la base de données : " . $ex->getMessage());
        }
    }

    // Création de la méthode getInstance
    // Méthode statique pour obtenir l'instance unique de la classe Database 
    // car constricteur privé

    public static function getInstance(){
        if(self::$instance === null){
            self::$instance = new Database(DB_HOST, DB_NAME, DB_USER, DB_PASSWORD);
        }
        return self::$instance;
    }

    //Méthode pour obtenir la connexion (getter)
    public function getConnexion(){
        return $this->connexion;
    }

}