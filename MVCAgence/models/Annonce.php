<?php
class Annonce{
    private $db;
    // Constructeur
    public function __construct(){
        $this->db = Database::getInstance();
    }

    // Récuperer toutes les annonces
    public function getAllAnnonces(){
        $cnx = $this->db->getConnexion();
        $req = "SELECT * FROM annonce";
        $cmd = $cnx->prepare($req);
        $cmd->execute();
        return $cmd->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAnnonceById($id){
        $cnx = $this->db->getConnexion();
        $req = "SELECT * FROM annonce WHERE id = :id";
        $cmd = $cnx->prepare($req);
        $cmd->bindParam(':id', $id, PDO::PARAM_INT);
        $cmd->execute();
        return $cmd->fetch(PDO::FETCH_ASSOC);
    }

    

}