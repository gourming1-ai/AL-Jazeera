<?php
include 'Autoload.php';
$router = new Router();
// la session démarre après le chargement de la configuration
Session::demarrer();
$router->routeRequest();
