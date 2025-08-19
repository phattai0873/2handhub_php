<?php
require_once './../config/db_connect.php';

$controller = $_GET['controller'] ?? 'product';
$action = $_GET['action'] ?? 'index';

$controllerName = ucfirst($controller) . 'Controller';
require_once "./controllers/admin/{$controllerName}.php";

$instance = new $controllerName($pdo);
if (method_exists($instance, $action)) {
    $instance->$action($pdo);
} else {
    echo "404 Not Found";
}
