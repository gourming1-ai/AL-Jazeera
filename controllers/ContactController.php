<?php
class ContactController
{
    // affichage du formulaire vide
    public function index()
    {
        $saisie = ['nom' => '', 'email' => '', 'message' => ''];
        $erreurs = [];
        $envoye = false;
        require_once "views/contact/index.php";
    }

    // vérification du formulaire (rien n'est envoyé ni enregistré)
    public function envoyer()
    {
        // si on arrive ici sans le formulaire, on affiche la page vide
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->index();
            return;
        }

        // récupération de la saisie
        $saisie = [];
        foreach (['nom', 'email', 'message'] as $champ) {
            $valeur = $_POST[$champ] ?? '';
            $saisie[$champ] = is_string($valeur) ? trim($valeur) : '';
        }

        // vérifications
        $erreurs = [];
        if ($saisie['nom'] === '' || strlen($saisie['nom']) > 100) {
            $erreurs['nom'] = "Indiquez votre nom (100 caractères maximum).";
        }
        if (!filter_var($saisie['email'], FILTER_VALIDATE_EMAIL)) {
            $erreurs['email'] = "Indiquez une adresse e-mail valide.";
        }
        if (strlen($saisie['message']) < 10 || strlen($saisie['message']) > 2000) {
            $erreurs['message'] = "Écrivez un message de 10 à 2000 caractères.";
        }

        $envoye = count($erreurs) === 0;
        require_once "views/contact/index.php";
    }
}
