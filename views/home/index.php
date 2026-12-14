<?php
/**
 * Vista de la pàgina principal (views/home/index.php)
 *
 * Presenta l'aplicació Gestor de Tasques MVC, els accessos ràpids principals
 * i un resum visual de les operacions CRUD disponibles.
 */

$basePathSegur = isset($basePath) ? (string) $basePath : '';
?>

<div class="animacio-entrada">
    <!-- Bloc principal de benvinguda -->
    <section class="targeta-app p-4 p-md-5 mb-4">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <span class="badge rounded-pill text-bg-light border text-primary mb-3 px-3 py-2">
                    <i class="bi bi-cpu me-1"></i> Arquitectura Model · Vista · Controlador
                </span>
                <h1 class="display-6 fw-bold mb-3">
                    Gestor de Tasques amb PHP i PDO
                </h1>
                <p class="lead text-secondary mb-4">
                    Organitza les teves tasques diàries de manera àgil i segura mitjançant una aplicació
                    web desenvolupada en PHP natiu amb patró MVC, sentències preparades i validació centralitzada.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="<?= htmlspecialchars($basePathSegur, ENT_QUOTES, 'UTF-8') ?>/tasques"
                       class="btn btn-indi btn-lg px-4">
                        <i class="bi bi-list-task me-2"></i>Veure les tasques
                    </a>
                    <a href="<?= htmlspecialchars($basePathSegur, ENT_QUOTES, 'UTF-8') ?>/tasques/create"
                       class="btn btn-turquesa btn-lg px-4">
                        <i class="bi bi-plus-lg me-2"></i>Crear nova tasca
                    </a>
                </div>
            </div>
            <div class="col-lg-4 text-center">
                <div class="p-4 rounded-4 bg-light border">
                    <i class="bi bi-kanban display-1 text-primary d-block mb-2"></i>
                    <div class="fw-semibold">Flux complet CRUD</div>
                    <small class="text-muted">Alta, consulta, modificació i eliminació</small>
                </div>
            </div>
        </div>
    </section>

    <!-- Targetes descriptives de les funcionalitats principals -->
    <section class="row g-4">
        <div class="col-sm-6 col-xl-3">
            <div class="targeta-app targeta-funcionalitat p-4 h-100">
                <div class="text-primary fs-3 mb-2">
                    <i class="bi bi-eye"></i>
                </div>
                <h2 class="h5 fw-bold">Consultar (Read)</h2>
                <p class="text-secondary small mb-0">
                    Revisa totes les tasques guardades a la base de dades i consulta el total de registres actius.
                </p>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="targeta-app targeta-funcionalitat p-4 h-100">
                <div class="text-success fs-3 mb-2">
                    <i class="bi bi-plus-circle"></i>
                </div>
                <h2 class="h5 fw-bold">Crear (Create)</h2>
                <p class="text-secondary small mb-0">
                    Afegeix noves tasques amb comprovació de camp obligatori i límit de 255 caràcters.
                </p>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="targeta-app targeta-funcionalitat p-4 h-100">
                <div class="text-warning fs-3 mb-2">
                    <i class="bi bi-pencil-square"></i>
                </div>
                <h2 class="h5 fw-bold">Editar (Update)</h2>
                <p class="text-secondary small mb-0">
                    Modifica el nom de qualsevol tasca existent conservant les dades si hi ha cap error de validació.
                </p>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="targeta-app targeta-funcionalitat p-4 h-100">
                <div class="text-danger fs-3 mb-2">
                    <i class="bi bi-trash3"></i>
                </div>
                <h2 class="h5 fw-bold">Eliminar (Delete)</h2>
                <p class="text-secondary small mb-0">
                    Esborra les tasques que ja no necessitis amb una confirmació prèvia abans de confirmar l'acció.
                </p>
            </div>
        </div>
    </section>
</div>
