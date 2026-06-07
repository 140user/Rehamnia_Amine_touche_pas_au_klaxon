<?php
session_start();

require_once __DIR__ . '/../vendor/autoload.php';
use Buki\Router\Router;

$router = new Router([
    'paths' => [
        'controllers' => __DIR__ . '/../src/Controllers', 
    ],
    'namespaces' => [
        'controllers' => 'Controllers',
    ],
    'base_folder' => '/Rehamnia_Amine_touche_pas_au_klaxon/public',
    'debug' => true 
]);

// Routes pour login/logout
$router->get('/', 'HomeController@index');
$router->get('/login', 'AuthController@loginForm');
$router->post('/login', 'AuthController@login'); 
$router->get('/logout', 'AuthController@logout');
// Routes pour la création d'un trajet
$router->get('/trajet/create', 'TrajetController@create');
$router->post('/trajet/create', 'TrajetController@store');
$router->get('/trajet/edit', 'TrajetController@edit');
$router->post('/trajet/edit', 'TrajetController@update');
$router->get('/trajet/delete', 'TrajetController@delete');

$router->run();