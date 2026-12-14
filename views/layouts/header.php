<?php
/**
 * Plantilla de capçalera (header.php)
 *
 * Defineix l'estructura HTML inicial, carrega Bootstrap 5 i Bootstrap Icons,
 * mostra la barra de navegació principal i renderitza els missatges flash.
 */

$basePathSegur = isset($basePath) ? (string) $basePath : '';
$titolSegur = isset($titolPagina) ? (string) $titolPagina : 'Gestor de Tasques MVC';
$rutaActual = isset($rutaActiva) ? (string) $rutaActiva : '';
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titolSegur, ENT_QUOTES, 'UTF-8') ?></title>

    <!-- Bootstrap 5 CSS via CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons via CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Fulla d'estils pròpia -->
    <link href="<?= htmlspecialchars($basePathSegur, ENT_QUOTES, 'UTF-8') ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="app-wrapper">
    <!-- Barra de navegació superior -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-personalitzada">
        <div class="container">
            <a class="navbar-brand fw-semibold d-flex align-items-center gap-2" href="<?= htmlspecialchars($basePathSegur, ENT_QUOTES, 'UTF-8') ?>/">
                <i class="bi bi-check2-square text-info"></i>
                <span>Tasques MVC</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal"
                    aria-controls="menuPrincipal" aria-expanded="false" aria-label="Commuta la navegació">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menuPrincipal">
                <ul class="navbar-nav ms-auto gap-lg-2">
                    <li class="nav-item">
                        <a class="nav-link <?= $rutaActual === 'inici' ? 'active fw-semibold' : '' ?>"
                           href="<?= htmlspecialchars($basePathSegur, ENT_QUOTES, 'UTF-8') ?>/">
                            <i class="bi bi-house-door me-1"></i>Inici
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $rutaActual === 'tasques' ? 'active fw-semibold' : '' ?>"
                           href="<?= htmlspecialchars($basePathSegur, ENT_QUOTES, 'UTF-8') ?>/tasques">
                            <i class="bi bi-list-check me-1"></i>Tasques
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $rutaActual === 'tasques_create' ? 'active fw-semibold' : '' ?>"
                           href="<?= htmlspecialchars($basePathSegur, ENT_QUOTES, 'UTF-8') ?>/tasques/create">
                            <i class="bi bi-plus-circle me-1"></i>Nova tasca
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Contingut principal de cada vista -->
    <main class="app-main">
        <div class="container">
            <?= FlashMessages::renderitzar() ?>
