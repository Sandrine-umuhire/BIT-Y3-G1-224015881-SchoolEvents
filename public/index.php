<?php
// Front controller: index.php?r=controller/action
require __DIR__ . '/../app/bootstrap.php';

$routes = [
    'home'    => 'HomeController',
    'auth'    => 'AuthController',
    'events'  => 'EventController',
    'schools' => 'SchoolController',
    'rsvps'   => 'RsvpController',
    'users'   => 'UserController',
    'api'     => 'ApiController',
];

$route = $_GET['r'] ?? 'home/index';
[$name, $action] = array_pad(explode('/', $route, 2), 2, 'index');

if (!isset($routes[$name]) || !preg_match('/^[a-z_]+$/', $action)
    || !method_exists($routes[$name], $action)) {
    http_response_code(404);
    view('errors/404');
    exit;
}

try {
    (new $routes[$name])->$action();
} catch (PDOException $e) {
    http_response_code(500);
    error_log($e->getMessage());
    view('errors/500');
}
