<?php

declare(strict_types=1);

session_start();

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/models/Tasca.php';
require_once __DIR__ . '/helpers/FlashMessages.php';
require_once __DIR__ . '/helpers/Validator.php';
require_once __DIR__ . '/controllers/HomeController.php';
require_once __DIR__ . '/controllers/TaskController.php';
require_once __DIR__ . '/Router.php';

/**
 * Escapa un valor per mostrar-lo de forma segura a l'HTML (evita XSS).
 */
function e(string|int|null $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$router = new Router();

// Rutes fixes
$router->get('/', [HomeController::class, 'index']);
$router->get('/tasques', [TaskController::class, 'index']);
$router->get('/tasques/create', [TaskController::class, 'create']);
$router->post('/tasques', [TaskController::class, 'store']);

// Rutes dinàmiques
$router->get('/tasques/{id}/edit', [TaskController::class, 'edit']);
$router->post('/tasques/{id}', [TaskController::class, 'update']);
$router->post('/tasques/{id}/delete', [TaskController::class, 'destroy']);

try {
    $router->dispatch();
} catch (RuntimeException | PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    FlashMessages::error('S\'ha produït un error amb la base de dades. Comprova que MySQL està en marxa i que s\'ha importat database.sql.');
    (new HomeController())->index();
}
