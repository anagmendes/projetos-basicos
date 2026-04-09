<?php
require_once __DIR__ . '/../vendor/autoload.php';

require_once '../core/Router.php';

$router = new Router();

$router->get('/', 'UserController', 'index');
$router->get('/users', 'UserController', 'index');
$router->post('/users/store', 'UserController', 'store');
$router->get('/users/delete', 'UserController', 'delete');

$router->dispatch(); 