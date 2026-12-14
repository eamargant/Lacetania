<?php
/**
 * Vista: pàgina principal (GET /).
 */
$features = [
    ['bi-eye',          'text-primary', 'Visualitzar', 'Consulta totes les tasques', '/tasques'],
    ['bi-plus-square',  'text-success', 'Crear',       'Afegeix noves tasques',      '/tasques/create'],
    ['bi-pencil-square','text-warning', 'Editar',      'Modifica tasques existents', '/tasques'],
    ['bi-trash3',       'text-danger',  'Eliminar',    'Esborra tasques',            '/tasques'],
];
?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card hero-card border-0 shadow text-center fade-in">
            <div class="card-body p-5">
                <i class="bi bi-check2-square hero-icon"></i>
                <h1 class="fw-bold text-primary mt-2">Mini MVC</h1>
                <p class="text-muted mb-4">Gestor de tasques amb PHP i Bootstrap</p>
                <div class="row g-3 justify-content-center">
                    <div class="col-sm-6">
                        <a href="<?= e(Router::url('/tasques')) ?>" class="btn btn-primary w-100">
                            <i class="bi bi-list-ul"></i> Veure tasques
                        </a>
                    </div>
                    <div class="col-sm-6">
                        <a href="<?= e(Router::url('/tasques/create')) ?>" class="btn btn-success w-100">
                            <i class="bi bi-plus-circle"></i> Nova tasca
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3 mt-3">
            <?php foreach ($features as $i => [$icon, $color, $label, $desc, $href]): ?>
                <div class="col-6 col-md-3">
                    <a href="<?= e(Router::url($href)) ?>" class="card feature-card h-100 text-center text-decoration-none fade-in"
                       style="animation-delay: <?= ($i + 1) * 80 ?>ms">
                        <div class="card-body">
                            <i class="bi <?= $icon ?> <?= $color ?> fs-3"></i>
                            <h6 class="mt-2 mb-1 text-body"><?= e($label) ?></h6>
                            <small class="text-muted"><?= e($desc) ?></small>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
