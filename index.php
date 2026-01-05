<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);



$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);


//remove trailing slash

$uri = rtrim($uri, '/');


if ($uri === '' || $uri === '/home') {
    require 'pages/home.php';
} elseif ($uri === '/class') {
    require 'pages/class.php';
}elseif ($uri === '/about') {
    require 'pages/about.php';
} else {
    http_response_code(404);
    echo "404 Not Found";
}


?>