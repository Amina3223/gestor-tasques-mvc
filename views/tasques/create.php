<?php
/**
 * Vista de creació de tasques (views/tasques/create.php)
 *
 * Mostra el formulari per afegir una nova tasca, les molles de pa,
 * els missatges d'error de validació i el valor introduït prèviament si cal.
 */

$basePathSegur = isset($basePath) ? (string) $basePath : '';
$valorNom = isset($nomTasca) ? (string) $nomTasca : '';
$missatgeErrorCamp = isset($errorNom) && $errorNom !== '' ? (string) $errorNom : null;
?>

<div class="animacio-entrada">
    <!-- Navegació amb breadcrumbs -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item">
                <a href="<?= htmlspecialchars($basePathSegur, ENT_QUOTES, 'UTF-8') ?>/" class="text-decoration-none">
                    <i class="bi bi-house-door me-1"></i>Inici
                </a>
            </li>
            <li class="breadcrumb-item">
                <a href="<?= htmlspecialchars($basePathSegur, ENT_QUOTES, 'UTF-8') ?>/tasques" class="text-decoration-none">
                    Tasques
                </a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">Nova tasca</li>
        </ol>
    </nav>

    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="targeta-app p-4 p-md-5">
                <h1 class="h3 fw-bold mb-1">
                    <i class="bi bi-plus-circle text-success me-2"></i>Nova Tasca
                </h1>
                <p class="text-secondary mb-4">
                    Introdueix el nom de la nova tasca per afegir-la al llistat.
                </p>

                <form method="POST"
                      action="<?= htmlspecialchars($basePathSegur, ENT_QUOTES, 'UTF-8') ?>/tasques"
                      novalidate>
                    <div class="mb-4">
                        <label for="nom" class="form-label fw-semibold">
                            Nom de la tasca <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               id="nom"
                               name="nom"
                               maxlength="255"
                               class="form-control form-control-lg <?= $missatgeErrorCamp !== null ? 'is-invalid' : '' ?>"
                               placeholder="Ex: Revisar els apunts de PHP"
                               value="<?= htmlspecialchars($valorNom, ENT_QUOTES, 'UTF-8') ?>">
                        <div class="form-text">
                            Camp obligatori · Màxim 255 caràcters.
                        </div>
                        <?php if ($missatgeErrorCamp !== null): ?>
                            <div class="invalid-feedback">
                                <?= htmlspecialchars($missatgeErrorCamp, ENT_QUOTES, 'UTF-8') ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="<?= htmlspecialchars($basePathSegur, ENT_QUOTES, 'UTF-8') ?>/tasques"
                           class="btn btn-outline-secondary px-4">
                            <i class="bi bi-x-lg me-1"></i>Cancel·lar
                        </a>
                        <button type="submit" class="btn btn-indi px-4">
                            <i class="bi bi-check-lg me-1"></i>Guardar tasca
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
