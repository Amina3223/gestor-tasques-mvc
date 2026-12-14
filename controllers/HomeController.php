<?php

/**
 * Classe HomeController (Controlador)
 *
 * Gestiona la pàgina d'inici de l'aplicació i la visualització de la pàgina d'error 404.
 */
class HomeController
{
    // Ruta base de l'aplicació per construir enllaços i rutes d'actius
    private string $basePath;

    /**
     * Constructor de HomeController.
     *
     * @param string $basePath Ruta base calculada pel Router
     */
    public function __construct(string $basePath = '')
    {
        $this->basePath = $basePath;
    }

    /**
     * Mostra la pàgina principal de benvinguda del gestor de tasques.
     */
    public function index(): void
    {
        $basePath = $this->basePath;
        $titolPagina = 'Inici · Gestor de Tasques MVC';
        $rutaActiva = 'inici';

        require_once __DIR__ . '/../views/layouts/header.php';
        require_once __DIR__ . '/../views/home/index.php';
        require_once __DIR__ . '/../views/layouts/footer.php';
    }

    /**
     * Mostra la pàgina d'error 404 quan una ruta o un recurs no existeix.
     */
    public function notFound(): void
    {
        if (!headers_sent()) {
            http_response_code(404);
        }

        $basePath = $this->basePath;
        $titolPagina = '404 · Pàgina no trobada';
        $rutaActiva = '';

        require_once __DIR__ . '/../views/layouts/header.php';
        require_once __DIR__ . '/../views/home/404.php';
        require_once __DIR__ . '/../views/layouts/footer.php';
    }
}
