<?php
require_once __DIR__ . '/../config/db_connect.php';

$folder = $_GET['folder'] ?? 'user';    
$controller = $_GET['controller'] ?? 'home'; 
$action = $_GET['action'] ?? 'index';      

$controllerName = ucfirst($controller) . 'Controller';
$controllerPath = __DIR__ . "/../app/controllers/{$folder}/{$controllerName}.php";

if (file_exists($controllerPath)) {
    require_once $controllerPath;

    if (class_exists($controllerName)) {
        $instance = new $controllerName($pdo);

        if (method_exists($instance, $action)) {
            $instance->$action();
        } else {
            http_response_code(404);
            echo "404 - Action '{$action}' not found in {$controllerName}";
        }
    } else {
        http_response_code(404);
        echo "404 - Controller class '{$controllerName}' not found";
    }
} else {
    http_response_code(404);
    echo "404 - Controller file '{$controllerPath}' not found";
}
