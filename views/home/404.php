<?php
/**
 * Vista d'error 404 (views/home/404.php)
 *
 * Es mostra quan la ruta sol·licitada no existeix o quan l'identificador
 * d'una tasca no és vàlid o no es troba a la base de dades.
 */

$basePathSegur = isset($basePath) ? (string) $basePath : '';
?>

<div class="animacio-entrada py-3">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="targeta-app p-4 p-md-5 text-center border-top border-4 border-danger">
                <div class="display-4 text-danger mb-2">
                    <i class="bi bi-compass"></i>
                </div>
                <span class="badge text-bg-danger-subtle text-danger border border-danger-subtle mb-2 px-3 py-2">
                    Error HTTP 404
                </span>
                <h1 class="h2 fw-bold mb-3">Pàgina no trobada</h1>
                <p class="text-secondary mb-4">
                    La pàgina o la tasca que estàs intentant consultar no existeix, ha estat eliminada
                    o l'identificador introduït no és vàlid.
                </p>

                <div class="d-flex flex-wrap justify-content-center gap-2 mb-4">
                    <a href="<?= htmlspecialchars($basePathSegur, ENT_QUOTES, 'UTF-8') ?>/"
                       class="btn btn-indi px-4">
                        <i class="bi bi-house-door me-1"></i>Tornar a l'inici
                    </a>
                    <a href="<?= htmlspecialchars($basePathSegur, ENT_QUOTES, 'UTF-8') ?>/tasques"
                       class="btn btn-outline-secondary px-4">
                        <i class="bi bi-list-ul me-1"></i>Anar al llistat de tasques
                    </a>
                </div>

                <div class="bg-light rounded-3 p-3 text-start small text-secondary border">
                    <div class="fw-semibold text-dark mb-1">
                        <i class="bi bi-lightbulb me-1 text-warning"></i>Suggeriments:
                    </div>
                    <ul class="mb-0 ps-3">
                        <li>Comprova que l'adreça URL estigui ben escrita.</li>
                        <li>Verifica que l'ID de la tasca sigui un número enter positiu existent.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
