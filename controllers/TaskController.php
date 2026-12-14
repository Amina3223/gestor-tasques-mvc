<?php

require_once __DIR__ . '/../models/Tasca.php';
require_once __DIR__ . '/../helpers/Validator.php';
require_once __DIR__ . '/../helpers/FlashMessages.php';

/**
 * Classe TaskController (Controlador)
 *
 * Coordina les operacions CRUD (Crear, Llegir, Actualitzar, Eliminar) per a les tasques,
 * validant les entrades amb Validator, accedint al model Tasca i enviant missatges flash.
 */
class TaskController
{
    // Instància del model Tasca
    private Tasca $modelTasca;

    // Ruta base de l'aplicació per a redireccions i enllaços
    private string $basePath;

    /**
     * Constructor de TaskController.
     *
     * @param string $basePath Ruta base calculada pel Router
     */
    public function __construct(string $basePath = '')
    {
        $this->modelTasca = new Tasca();
        $this->basePath = $basePath;
    }

    /**
     * Redirigeix cap a una URL interna de l'aplicació respectant el basePath.
     *
     * @param string $rutaRelativa Ruta relativa (ex: "/tasques" o "/tasques/1/edit")
     */
    private function redirigir(string $rutaRelativa): void
    {
        $desti = $this->basePath . '/' . ltrim($rutaRelativa, '/');
        header('Location: ' . $desti);
        exit;
    }

    /**
     * Llista totes les tasques registrades i mostra el recompte total (READ).
     */
    public function index(): void
    {
        $tasques = $this->modelTasca->getAll();
        $totalTasques = count($tasques);
        $basePath = $this->basePath;
        $titolPagina = 'Llistat de Tasques · Gestor de Tasques MVC';
        $rutaActiva = 'tasques';

        require_once __DIR__ . '/../views/layouts/header.php';
        require_once __DIR__ . '/../views/tasques/index.php';
        require_once __DIR__ . '/../views/layouts/footer.php';
    }

    /**
     * Mostra el formulari per crear una nova tasca (CREATE - formulari).
     */
    public function create(): void
    {
        $dadesAnteriors = Validator::obtenirINetejarDadesAnteriors();
        $nomTasca = isset($dadesAnteriors['nom']) ? (string) $dadesAnteriors['nom'] : '';
        $errorNom = isset($dadesAnteriors['error_nom']) ? (string) $dadesAnteriors['error_nom'] : null;

        $basePath = $this->basePath;
        $titolPagina = 'Nova Tasca · Gestor de Tasques MVC';
        $rutaActiva = 'tasques_create';

        require_once __DIR__ . '/../views/layouts/header.php';
        require_once __DIR__ . '/../views/tasques/create.php';
        require_once __DIR__ . '/../views/layouts/footer.php';
    }

    /**
     * Processa l'enviament del formulari de creació d'una nova tasca (CREATE - processar).
     */
    public function store(): void
    {
        $nomCru = $_POST['nom'] ?? '';
        $validador = new Validator();
        $nomValid = $validador->validarNomTasca($nomCru);

        // Si la validació falla, es guarda el missatge d'error i el valor escrit i es torna al formulari
        if ($validador->teErrors() || $nomValid === null) {
            $missatgeError = $validador->primerError() ?? 'El nom de la tasca no és vàlid.';

            Validator::guardarDadesAnteriors([
                'nom'       => (string) $nomCru,
                'error_nom' => $missatgeError,
            ]);

            FlashMessages::afegir('error', $missatgeError);
            $this->redirigir('/tasques/create');
        }

        // Insereix la tasca a la base de dades a través del model
        $nouId = $this->modelTasca->create($nomValid);

        if ($nouId !== null) {
            FlashMessages::afegir('success', 'La tasca "' . $nomValid . '" s\'ha creat correctament.');
            $this->redirigir('/tasques');
        }

        // Si hi ha un error inesperat a la base de dades, conserva el valor i torna al formulari
        $missatgeBd = 'No s\'ha pogut guardar la tasca a la base de dades.';
        Validator::guardarDadesAnteriors([
            'nom'       => (string) $nomCru,
            'error_nom' => $missatgeBd,
        ]);
        FlashMessages::afegir('error', $missatgeBd);
        $this->redirigir('/tasques/create');
    }

    /**
     * Mostra el formulari d'edició d'una tasca existent (UPDATE - formulari).
     *
     * @param mixed $id Identificador rebut per la URL
     */
    public function edit($id): void
    {
        $idValid = Validator::validarIdPositiu($id);
        if ($idValid === null) {
            $homeController = new HomeController($this->basePath);
            $homeController->notFound();
            return;
        }

        $tasca = $this->modelTasca->find($idValid);
        if ($tasca === null) {
            $homeController = new HomeController($this->basePath);
            $homeController->notFound();
            return;
        }

        $dadesAnteriors = Validator::obtenirINetejarDadesAnteriors();
        $nomTasca = array_key_exists('nom', $dadesAnteriors)
            ? (string) $dadesAnteriors['nom']
            : (string) $tasca['nom'];
        $errorNom = isset($dadesAnteriors['error_nom']) ? (string) $dadesAnteriors['error_nom'] : null;

        $basePath = $this->basePath;
        $titolPagina = 'Editar Tasca #' . $idValid . ' · Gestor de Tasques MVC';
        $rutaActiva = 'tasques';

        require_once __DIR__ . '/../views/layouts/header.php';
        require_once __DIR__ . '/../views/tasques/edit.php';
        require_once __DIR__ . '/../views/layouts/footer.php';
    }

    /**
     * Processa l'actualització d'una tasca existent (UPDATE - processar).
     *
     * @param mixed $id Identificador rebut per la URL
     */
    public function update($id): void
    {
        $idValid = Validator::validarIdPositiu($id);
        if ($idValid === null) {
            $homeController = new HomeController($this->basePath);
            $homeController->notFound();
            return;
        }

        // Comprova que la tasca existeix abans d'intentar actualitzar-la
        $tascaExistent = $this->modelTasca->find($idValid);
        if ($tascaExistent === null) {
            $homeController = new HomeController($this->basePath);
            $homeController->notFound();
            return;
        }

        $nomCru = $_POST['nom'] ?? '';
        $validador = new Validator();
        $nomValid = $validador->validarNomTasca($nomCru);

        if ($validador->teErrors() || $nomValid === null) {
            $missatgeError = $validador->primerError() ?? 'El nom de la tasca no és vàlid.';

            Validator::guardarDadesAnteriors([
                'nom'       => (string) $nomCru,
                'error_nom' => $missatgeError,
            ]);

            FlashMessages::afegir('error', $missatgeError);
            $this->redirigir('/tasques/' . $idValid . '/edit');
        }

        $actualitzat = $this->modelTasca->update($idValid, $nomValid);

        if ($actualitzat) {
            FlashMessages::afegir('success', 'La tasca #' . $idValid . ' s\'ha actualitzat correctament.');
            $this->redirigir('/tasques');
        }

        $missatgeBd = 'No s\'ha pogut actualitzar la tasca.';
        Validator::guardarDadesAnteriors([
            'nom'       => (string) $nomCru,
            'error_nom' => $missatgeBd,
        ]);
        FlashMessages::afegir('error', $missatgeBd);
        $this->redirigir('/tasques/' . $idValid . '/edit');
    }

    /**
     * Processa l'eliminació d'una tasca existent (DELETE).
     *
     * @param mixed $id Identificador rebut per la URL
     */
    public function delete($id): void
    {
        $idValid = Validator::validarIdPositiu($id);
        if ($idValid === null) {
            $homeController = new HomeController($this->basePath);
            $homeController->notFound();
            return;
        }

        $tascaExistent = $this->modelTasca->find($idValid);
        if ($tascaExistent === null) {
            $homeController = new HomeController($this->basePath);
            $homeController->notFound();
            return;
        }

        $eliminat = $this->modelTasca->delete($idValid);

        if ($eliminat) {
            FlashMessages::afegir('success', 'La tasca "' . $tascaExistent['nom'] . '" s\'ha eliminat correctament.');
        } else {
            FlashMessages::afegir('error', 'No s\'ha pogut eliminar la tasca seleccionada.');
        }

        $this->redirigir('/tasques');
    }
}
