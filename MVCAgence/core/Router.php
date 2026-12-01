<?php
require 'config.php';
class Router{

public function RouteRequest() {
// Récupérer l'URL de la requête par défaut
$url=isset($_GET['url']) ? $_GET['url'] : '/';
//Découper l4URL en différentes parties grâce au /
$urlPart = explode('/',trim($url,'/'));
// Déterminer le nom du contrôlleur à partir de la première partie de l'URL
$controllerNom = !empty($urlPart[0]) ? ucfirst($urlPart[0]).'Controller' : 'HomeController';
//Déterminer l'action à partir de la deuxième partie de l'URL ou utiliser 'index'
$action = !empty($urlPart[1]) ? $urlPart[1] : 'index';
// Construire le chemin du fichier du contrôleur
$controllerFile = 'controllers/'.$controllerNom.'.php';

// Vérifier si le chemin du contrôleur existe
if(file_exists($controllerFile)) {
    require_once $controllerFile;
    if (class_exists($controllerNom)) {
        $controller = new $controllerNom();
        if (method_exists($controller, $action)){
            // Récupérer les paramètres supplémentaires à partir 
            // de la 3ième partie de l'URL
            $params = array_slice($urlPart,2);
            $uneReflectionMethod = new ReflectionMethod($controller,$action);
            $methodParams = $uneReflectionMethod->getParameters();
            // Vérifier si on a des paramètres
            // si oui, appeler une méthode avec paramètres
            // si non, appeler une méthode sans paramètre
            if (count($methodParams) >0) {
                // Si le nbre de paramètres passés dans l'URL est
                // supérieur ou non au nombre de paramètres requis
                // par la méthode
                if(count($params) >= count($methodParams)) {
                    // appeler la méthode du contrôleur AVEC les paramètres
                    call_user_func_array([$controller,$action],$params);

                }
                else {
                    echo "Erreur 404 - Paramètres passés dans URL insuffisants !";
                }
            }
            else {
                //Appeler la méthode sans paramètre
                $controller->$action();
            }
            
        }
        else {
            echo "Erreur 404 - Page non trouvée - Méthode inexistante";
        }
    }
    else {
        echo "Erreur 404 - Page non trouvée - Classe inexistante";
    }
} else {
    echo "Erreur 404 - Page non trouvée - Contrôleur inexistant";
}

echo $controllerFile;


}




}