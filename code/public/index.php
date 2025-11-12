<?php
session_start();

require_once __DIR__ . '/../app/Core/Database.php';
require_once __DIR__ . '/../app/Core/Router.php';

$router = new Router();

// Routes principales
$router->addRoute('GET', '/', 'HomeController', 'index');
$router->addRoute('GET', 'adherents', 'AdherentController', 'index');
$router->addRoute('GET', 'adherents/create', 'AdherentController', 'create');
$router->addRoute('GET', 'adherents/edit', 'AdherentController', 'edit');
$router->addRoute('GET', 'activites', 'ActiviteController', 'index');
$router->addRoute('GET', 'seances', 'SeanceController', 'index');

// Routes POST
$router->addRoute('POST', 'adherents/store', 'AdherentController', 'store');
$router->addRoute('POST', 'adherents/update', 'AdherentController', 'update');
$router->addRoute('POST', 'adherents/delete', 'AdherentController', 'delete');

$router->dispatch();
