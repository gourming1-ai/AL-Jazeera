<?php

class User
{
    private $db;

    // contructeur
    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    // méthode pour récupérer un utilisateur par son identifiant de connexion
    public function getUserByLogin($login)
    {
        $cnx = $this->db->getConnection();
        $req = "SELECT idUser, login, pwd, pseudo, role FROM `USER` WHERE login = :login"; // requête préparée contre les injections SQL
        $cmd = $cnx->prepare($req);
        $cmd->bindParam(':login', $login, PDO::PARAM_STR);
        $cmd->execute();
        return $cmd->fetch(PDO::FETCH_ASSOC);
    }

    // méthode pour créer un compte client (le rôle est fixé par la base : "client")
    public function ajouterUser($login, $motDePasse, $pseudo)
    {
        $cnx = $this->db->getConnection();
        $req = "INSERT INTO `USER` (login, pwd, pseudo) VALUES (:login, :pwd, :pseudo)";
        $cmd = $cnx->prepare($req);
        $hash = password_hash($motDePasse, PASSWORD_DEFAULT); // le mot de passe n'est jamais stocké en clair
        $cmd->bindParam(':login', $login, PDO::PARAM_STR);
        $cmd->bindParam(':pwd', $hash, PDO::PARAM_STR);
        $cmd->bindParam(':pseudo', $pseudo, PDO::PARAM_STR);
        $cmd->execute();
        return $this->getUserByLogin($login);
    }
}
