<?php
class CompteController
{
    // page "Mon compte" (réservée aux utilisateurs connectés)
    public function index()
    {
        $user = Session::utilisateur();
        if (!$user) {
            header('Location: ' . ROOT . '/compte/connexion');
            return;
        }
        require_once "views/compte/index.php";
    }

    // CU6 : se connecter
    public function connexion()
    {
        $retour = $this->lireRetour();
        if (Session::utilisateur()) {
            $this->rediriger($retour);
            return;
        }

        $saisie = ['login' => ''];
        $erreurs = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $saisie['login'] = trim($this->champ('login'));
            $motDePasse = $this->champ('pwd');

            if (!Session::verifierJeton($_POST['jeton'] ?? null)) {
                $erreurs['formulaire'] = "Le formulaire a expiré, veuillez réessayer.";
            } else {
                $userModel = new User();
                $user = $userModel->getUserByLogin($saisie['login']);
                // même message si l'identifiant ou le mot de passe est faux
                if ($user && password_verify($motDePasse, $user['pwd'])) {
                    Session::connecter($user);
                    $this->rediriger($retour);
                    return;
                }
                $erreurs['formulaire'] = "Identifiant ou mot de passe incorrect.";
            }
        }

        require_once "views/compte/connexion.php";
    }

    // CU5 : créer un compte
    public function inscription()
    {
        $retour = $this->lireRetour();
        if (Session::utilisateur()) {
            $this->rediriger($retour);
            return;
        }

        $saisie = ['login' => '', 'pseudo' => ''];
        $erreurs = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $saisie['login'] = trim($this->champ('login'));
            $saisie['pseudo'] = trim($this->champ('pseudo'));
            $motDePasse = $this->champ('pwd');
            $confirmation = $this->champ('confirmation');

            // vérifications
            if (!preg_match('/^[A-Za-z0-9._@+-]{3,100}$/', $saisie['login'])) {
                $erreurs['login'] = "3 à 100 caractères : lettres sans accent, chiffres ou . _ - @ +";
            }
            if (strlen($saisie['pseudo']) < 2 || strlen($saisie['pseudo']) > 100) {
                $erreurs['pseudo'] = "Choisissez un pseudo de 2 à 100 caractères.";
            }
            // au-delà de 72 caractères, le hachage ignore la suite
            if (strlen($motDePasse) < 8 || strlen($motDePasse) > 72) {
                $erreurs['pwd'] = "Le mot de passe doit contenir de 8 à 72 caractères.";
            }
            if ($motDePasse !== $confirmation) {
                $erreurs['confirmation'] = "Les deux mots de passe sont différents.";
            }
            if (!Session::verifierJeton($_POST['jeton'] ?? null)) {
                $erreurs['formulaire'] = "Le formulaire a expiré, veuillez réessayer.";
            }

            if (count($erreurs) === 0) {
                $userModel = new User();
                if ($userModel->getUserByLogin($saisie['login'])) {
                    $erreurs['login'] = "Cet identifiant est déjà utilisé.";
                } else {
                    // le compte est créé puis connecté directement
                    Session::connecter($userModel->ajouterUser($saisie['login'], $motDePasse, $saisie['pseudo']));
                    $this->rediriger($retour);
                    return;
                }
            }
        }

        require_once "views/compte/inscription.php";
    }

    // CU8 : se déconnecter (uniquement depuis le bouton du formulaire)
    public function deconnexion()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && Session::verifierJeton($_POST['jeton'] ?? null)) {
            Session::deconnecter();
            header('Location: ' . ROOT . '/compte/connexion?deconnecte=1');
            return;
        }
        header('Location: ' . ROOT . '/compte');
    }

    // lit un champ du formulaire (toujours un texte)
    private function champ($nom)
    {
        $valeur = $_POST[$nom] ?? '';
        return is_string($valeur) ? $valeur : '';
    }

    // page à rouvrir après connexion : seules les fiches parfum sont acceptées
    private function lireRetour()
    {
        $retour = $_POST['retour'] ?? $_GET['retour'] ?? '';
        if (is_string($retour) && preg_match('#^parfum/getParfumById/[0-9]{1,9}$#', $retour)) {
            return $retour;
        }
        return '';
    }

    private function rediriger($retour)
    {
        header('Location: ' . ROOT . '/' . ($retour !== '' ? $retour : 'compte'));
    }
}
