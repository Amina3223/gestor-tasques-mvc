<?php
/**
 * Vista d'edició de tasques (views/tasques/edit.php)
 *
 * Mostra el formulari per modificar una tasca existent, les molles de pa,
 * els missatges d'error de validació i la conservació del valor escrit.
 */

$basePathSegur = isset($basePath) ? (string) $basePath : '';
$idTasca = isset($tasca['id']) ? (int) $tasca['id'] : 0;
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
            <li class="breadcrumb-item active" aria-current="page">Editar tasca #<?= $idTasca ?></li>
        </ol>
    </nav>

    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="targeta-app p-4 p-md-5">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="badge text-bg-light border text-primary">
                        Identificador #<?= $idTasca ?>
                    </span>
                </div>
                <h1 class="h3 fw-bold mb-1">
                    <i class="bi bi-pencil-square text-warning me-2"></i>Editar Tasca
                </h1>
                <p class="text-secondary mb-4">
                    Actualitza el nom d'aquesta tasca i desa els canvis.
                </p>

                <form method="POST"
                      action="<?= htmlspecialchars($basePathSegur, ENT_QUOTES, 'UTF-8') ?>/tasques/<?= $idTasca ?>"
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
                            <i class="bi bi-arrow-repeat me-1"></i>Actualitzar tasca
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
