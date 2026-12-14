<?php

/**
 * Punt d'entrada únic (Front Controller) de l'aplicació Gestor de Tasques (MVC).
 * Configura la sessió, carrega les classes necessàries i registra totes les rutes.
 */

// Inicia la sessió si encara no està activa per suportar FlashMessages i dades del formulari
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Carrega les classes helpers, models i controladors
require_once __DIR__ . '/helpers/FlashMessages.php';
require_once __DIR__ . '/helpers/Validator.php';
require_once __DIR__ . '/models/Tasca.php';
require_once __DIR__ . '/controllers/HomeController.php';
require_once __DIR__ . '/controllers/TaskController.php';
require_once __DIR__ . '/Router.php';

// Crea la instància del Router i determina el basePath automàticament
$router = new Router();
$basePath = $router->getBasePath();

// Instàncies dels controladors principals
$homeController = new HomeController($basePath);
$taskController = new TaskController($basePath);

// Configura la pàgina d'error 404 per defecte per a rutes inexistents
$router->setNotFound(function () use ($homeController) {
    $homeController->notFound();
});

// =========================================================================
// Registre de rutes de l'aplicació (les rutes fixes es registren abans que
// les rutes dinàmiques amb paràmetres {id})
// =========================================================================

// Pàgina principal
$router->get('/', function () use ($homeController) {
    $homeController->index();
});

// Llistat de tasques (READ)
$router->get('/tasques', function () use ($taskController) {
    $taskController->index();
});

// Formulari de creació d'una nova tasca (ruta fixa abans de /tasques/{id})
$router->get('/tasques/create', function () use ($taskController) {
    $taskController->create();
});

// Processar la creació d'una nova tasca (CREATE)
$router->post('/tasques', function () use ($taskController) {
    $taskController->store();
});

// Formulari d'edició d'una tasca existent (UPDATE - pas 1)
$router->get('/tasques/{id}/edit', function ($id) use ($taskController) {
    $taskController->edit($id);
});

// Processar l'actualització d'una tasca existent (UPDATE - pas 2)
$router->post('/tasques/{id}', function ($id) use ($taskController) {
    $taskController->update($id);
});

// Processar l'eliminació d'una tasca existent (DELETE)
$router->post('/tasques/{id}/delete', function ($id) use ($taskController) {
    $taskController->delete($id);
});

// Resol la petició HTTP actual
$router->resoldre();
