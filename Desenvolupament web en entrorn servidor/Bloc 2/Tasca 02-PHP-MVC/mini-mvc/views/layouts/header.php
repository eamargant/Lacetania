<?php
/**
 * Capçalera comuna: <head>, barra de navegació i missatges flash.
 *
 * @var string $title  Títol de la pàgina.
 * @var string $active Element actiu del menú ('home', 'tasques', 'create').
 */
$title  = $title ?? 'Gestió de Tasques';
$active = $active ?? '';
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> · Gestió de Tasques</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= e(Router::url('assets/css/style.css')) ?>">
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-md navbar-dark app-navbar shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-semibold" href="<?= e(Router::url('/')) ?>">
            <i class="bi bi-clipboard-check me-1"></i> Gestió de Tasques
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu"
                aria-controls="menu" aria-expanded="false" aria-label="Obrir el menú">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link <?= $active === 'home' ? 'active' : '' ?>" href="<?= e(Router::url('/')) ?>">
                        <i class="bi bi-house-door"></i> Inici
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $active === 'tasques' ? 'active' : '' ?>" href="<?= e(Router::url('/tasques')) ?>">
                        <i class="bi bi-list-task"></i> Tasques
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $active === 'create' ? 'active' : '' ?>" href="<?= e(Router::url('/tasques/create')) ?>">
                        <i class="bi bi-plus-circle"></i> Nova tasca
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main class="flex-grow-1 py-4">
    <div class="container">
        <?= FlashMessages::display() ?>
