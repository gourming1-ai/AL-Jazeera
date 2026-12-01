<?php
class Session
{
    // démarre la session avec un cookie propre au site
    public static function demarrer()
    {
        ini_set('session.use_strict_mode', '1');
        session_name('AJSESSID');
        session_set_cookie_params([
            'path' => parse_url(ROOT, PHP_URL_PATH) ?: '/',
            'httponly' => true,
            'samesite' => 'Lax',
            'secure' => !empty($_SERVER['HTTPS']),
        ]);
        session_start();
    }

    // enregistre l'utilisateur connecté (jamais son mot de passe)
    public static function connecter($user)
    {
        // nouvel identifiant de session pour éviter la fixation de session
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'idUser' => (int) $user['idUser'],
            'login' => $user['login'],
            'pseudo' => $user['pseudo'],
            'role' => $user['role'],
        ];
        unset($_SESSION['jeton']);
    }

    // retourne l'utilisateur connecté, ou null
    public static function utilisateur()
    {
        return $_SESSION['user'] ?? null;
    }

    public static function deconnecter()
    {
        $_SESSION = [];
        $cookie = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires' => time() - 3600,
            'path' => $cookie['path'],
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_destroy();
    }

    // jeton CSRF placé dans les formulaires
    public static function jeton()
    {
        if (empty($_SESSION['jeton'])) {
            $_SESSION['jeton'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['jeton'];
    }

    public static function verifierJeton($jeton)
    {
        return is_string($jeton) && !empty($_SESSION['jeton']) && hash_equals($_SESSION['jeton'], $jeton);
    }
}
