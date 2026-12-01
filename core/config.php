<?php
// Adapter ROOT au nom du dossier placé dans C:\wamp64\www
if($_SERVER['SERVER_NAME']=='localhost'){
    define('ROOT','http://localhost/AlJazeeraDebut');
    define('DB_HOST','localhost');
    define('DB_NAME','parfumerie');
    define('DB_USER','root');
    define('DB_PASSWORD','');
} else {
    // adresse du site en ligne, à remplacer
    define('ROOT','http://www.maison-al-jazeera.example');
    define('DB_HOST','localhost');
    define('DB_NAME','parfumerie');
    define('DB_USER','root');
    define('DB_PASSWORD','');
}
