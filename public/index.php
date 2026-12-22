<?php
declare(strict_types=1);

session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Core/Helpers.php';
require_once __DIR__ . '/../app/Core/Controller.php';

spl_autoload_register(function (string $class): void {
    $paths = [
        __DIR__ . '/../app/Controllers/' . $class . '.php',
        __DIR__ . '/../app/Models/' . $class . '.php',
    ];
    foreach ($paths as $file) {
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

$routes = [
    'dashboard' => [
        'controller' => DashboardController::class,
        'actions' => ['index'],
    ],
    'products' => [
        'controller' => ProductController::class,
        'actions' => ['index', 'create', 'store', 'edit', 'update', 'delete'],
    ],
    'customers' => [
        'controller' => CustomerController::class,
        'actions' => ['index', 'create', 'store', 'edit', 'update', 'delete'],
    ],
    'orders' => [
        'controller' => OrderController::class,
        'actions' => ['index', 'create', 'store', 'detail', 'updateStatus', 'delete'],
    ],
];

$page = $_GET['page'] ?? 'dashboard';
$action = $_GET['action'] ?? 'index';

if (!isset($routes[$page]) || !in_array($action, $routes[$page]['actions'], true)) {
    $page = 'dashboard';
    $action = 'index';
}

try {
    // Uji koneksi PDO tunggal sebelum menjalankan controller
    db();

    $controllerClass = $routes[$page]['controller'];
    $controller = new $controllerClass();
    $controller->$action();
} catch (PDOException $e) {
    http_response_code(503);
    $errorMessage = $e->getMessage();
    require __DIR__ . '/../app/Views/errors/db_error.php';
} catch (Throwable $e) {
    http_response_code(500);
    $errorMessage = $e->getMessage();
    require __DIR__ . '/../app/Views/errors/db_error.php';
}
