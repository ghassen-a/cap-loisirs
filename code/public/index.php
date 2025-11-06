<?php
// Démarrage de la session
session_start();

// Chargement des classes Core
require_once __DIR__ . '/../app/Core/Database.php';
require_once __DIR__ . '/../app/Core/Router.php';

// Initialisation du routeur
$router = new Router();

// Routes
$router->addRoute('GET', '/', 'HomeController', 'index');
$router->addRoute('GET', 'adherents', 'AdherentController', 'index');
$router->addRoute('GET', 'activites', 'ActiviteController', 'index');

// Dispatch
$router->dispatch();
