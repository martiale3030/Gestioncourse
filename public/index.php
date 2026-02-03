<?php
// Front controller simple pour l'application MVC

// Configuration de base
require_once __DIR__ . '/../src/config/database.php';

// Autoload très simple pour les classes du dossier src
spl_autoload_register(function ($class) {
    $baseDir = __DIR__ . '/../src/';
    $classPath = $baseDir . str_replace('\\', '/', $class) . '.php';
    if (file_exists($classPath)) {
        require_once $classPath;
    }
});

// Détermination du contrôleur et de l'action via l'URL
// Par défaut : dashboard de gestion des courses
$controllerName = isset($_GET['controller']) ? $_GET['controller'] : 'purchase';
$actionName = isset($_GET['action']) ? $_GET['action'] : 'dashboard';

$controllerClass = 'Controllers\\' . ucfirst($controllerName) . 'Controller';

if (!class_exists($controllerClass)) {
    http_response_code(404);
    echo "Contrôleur introuvable.";
    exit;
}

$controller = new $controllerClass($pdo);

if (!method_exists($controller, $actionName)) {
    http_response_code(404);
    echo "Action introuvable.";
    exit;
}

// Exécute l'action
$controller->$actionName();

