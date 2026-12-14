<?php
/**
 * Vista del llistat de tasques (views/tasques/index.php)
 *
 * Mostra les molles de pa (breadcrumbs), el total de tasques registrades,
 * la taula amb totes les tasques (o un estat buit si no n'hi ha cap),
 * els accessos a editar i un formulari d'eliminació amb confirmació JavaScript.
 */

$basePathSegur = isset($basePath) ? (string) $basePath : '';
$llistaTasques = isset($tasques) && is_array($tasques) ? $tasques : [];
$recompteTotal = isset($totalTasques) ? (int) $totalTasques : count($llistaTasques);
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
            <li class="breadcrumb-item active" aria-current="page">Tasques</li>
        </ol>
    </nav>

    <!-- Capçalera de la secció i botó per crear una nova tasca -->
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <h1 class="h2 fw-bold mb-1">
                <i class="bi bi-list-check text-primary me-2"></i>Llistat de Tasques
            </h1>
            <p class="text-secondary mb-0">
                Gestiona les tasques emmagatzemades a la base de dades.
            </p>
        </div>
        <a href="<?= htmlspecialchars($basePathSegur, ENT_QUOTES, 'UTF-8') ?>/tasques/create"
           class="btn btn-turquesa px-3 py-2">
            <i class="bi bi-plus-lg me-1"></i>Nova tasca
        </a>
    </div>

    <!-- Targeta principal amb el llistat o l'estat buit -->
    <div class="targeta-app overflow-hidden">
        <?php if ($recompteTotal === 0): ?>
            <!-- Estat buit quan no hi ha cap tasca registrada -->
            <div class="estat-buit">
                <i class="bi bi-inbox display-3 d-block mb-3 text-secondary"></i>
                <h2 class="h4 fw-semibold text-dark mb-2">Encara no hi ha cap tasca registrada</h2>
                <p class="mb-4">
                    Crea la primera tasca per començar a utilitzar el gestor.
                </p>
                <a href="<?= htmlspecialchars($basePathSegur, ENT_QUOTES, 'UTF-8') ?>/tasques/create"
                   class="btn btn-indi px-4">
                    <i class="bi bi-plus-circle me-1"></i>Afegir la primera tasca
                </a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table taula-tasques align-middle mb-0">
                    <thead>
                        <tr>
                            <th scope="col" style="width: 90px;">ID</th>
                            <th scope="col">Nom de la tasca</th>
                            <th scope="col" class="text-end" style="width: 210px;">Accions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($llistaTasques as $filaTasca): ?>
                            <?php
                            $idTasca = (int) $filaTasca['id'];
                            $nomTasca = (string) $filaTasca['nom'];
                            $nomEscapat = htmlspecialchars($nomTasca, ENT_QUOTES, 'UTF-8');
                            ?>
                            <tr>
                                <td class="fw-semibold text-secondary">#<?= $idTasca ?></td>
                                <td class="fw-medium"><?= $nomEscapat ?></td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-2">
                                        <a href="<?= htmlspecialchars($basePathSegur, ENT_QUOTES, 'UTF-8') ?>/tasques/<?= $idTasca ?>/edit"
                                           class="btn btn-sm btn-outline-primary"
                                           title="Editar tasca">
                                            <i class="bi bi-pencil-square me-1"></i>Editar
                                        </a>

                                        <!-- Formulari POST per eliminar amb confirmació prèvia en JavaScript -->
                                        <form method="POST"
                                              action="<?= htmlspecialchars($basePathSegur, ENT_QUOTES, 'UTF-8') ?>/tasques/<?= $idTasca ?>/delete"
                                              class="d-inline formulari-eliminar"
                                              data-nom-tasca="<?= $nomEscapat ?>">
                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger"
                                                    title="Eliminar tasca">
                                                <i class="bi bi-trash3 me-1"></i>Eliminar
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Resum amb el total de tasques registrades -->
            <div class="px-4 py-3 bg-light border-top d-flex justify-content-between align-items-center small">
                <span class="text-secondary">
                    <i class="bi bi-bar-chart-fill text-primary me-1"></i>
                    Total de tasques registrades: <strong class="text-dark"><?= $recompteTotal ?></strong>
                </span>
                <span class="text-muted">Taula: tasques</span>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
// Demana confirmació a l'usuari abans d'enviar qualsevol formulari d'eliminació de tasca
document.addEventListener('DOMContentLoaded', function () {
    const formularisEliminar = document.querySelectorAll('.formulari-eliminar');

    formularisEliminar.forEach(function (formulari) {
        formulari.addEventListener('submit', function (event) {
            const nomTasca = formulari.getAttribute('data-nom-tasca') || 'aquesta tasca';
            const confirmat = confirm('Estàs segur que vols eliminar la tasca "' + nomTasca + '"?');

            if (!confirmat) {
                event.preventDefault();
            }
        });
    });
});
</script>
