<?php
if($_SERVER['SERVER_NAME'] == 'localhost')
{
    define('ROOT', 'http://localhost/MVCAgence');
    define('DB_HOST', 'localhost');
    define('DB_NAME', 'bdMVCAgence');
    define('DB_USER', 'root');
    define('DB_PASSWORD', '');
} else {
    define('ROOT', 'http://www.monSite.com');
    define('DB_HOST', 'localhost');
    define('DB_NAME', 'bdMVCAgence');
    define('DB_USER', 'root');
    define('DB_PASSWORD', '');
}