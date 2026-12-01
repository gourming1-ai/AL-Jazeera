<?php
class Autoload {
     public static function register() {
        // Enregistrer la méthode load() comme autoloader
        spl_autoload_register([__CLASS__, 'load']);
    }
    
    public static function load($classNom) {
        // Définir le répertoire de base pour les classes
        $baseDir = __DIR__ . '/';
        // Définir les répertoires à parcourir pour trouver les classes
       $repertoires = [
            'controllers/',
            'models/',
            'views/',
            'core/',
            '/'
            
        ];

        // Parcourir les répertoires pour trouver le fichier de la classe
        foreach ($repertoires as $repertoire) {
            // Construire le chemin complet du fichier de la classe
            $file = $baseDir . $repertoire . $classNom . '.php';
            // Vérifier si le fichier existe, si oui, l'inclure et retourner
            if (file_exists($file)) {
                include($file);
                return;
            }
        }
    }
}

Autoload::register(); // Enregistrer l'autoloader