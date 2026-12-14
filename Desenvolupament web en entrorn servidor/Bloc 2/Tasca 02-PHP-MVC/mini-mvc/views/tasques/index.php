<?php
/**
 * Vista: llistat de tasques (GET /tasques).
 *
 * @var array<int, array{id:int, nom:string}> $tasques
 * @var int $total
 */
?>
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= e(Router::url('/')) ?>"><i class="bi bi-house-door-fill"></i> Inici</a></li>
        <li class="breadcrumb-item active" aria-current="page">Tasques</li>
    </ol>
</nav>

<div class="d-flex justify-content-between align-items-center mb-3 fade-in">
    <h2 class="h4 mb-0"><i class="bi bi-list-ul text-primary"></i> Llistat de tasques</h2>
    <a href="<?= e(Router::url('/tasques/create')) ?>" class="btn btn-success btn-sm">
        <i class="bi bi-plus-circle"></i> Nova tasca
    </a>
</div>

<?php if (empty($tasques)): ?>
    <div class="card empty-state text-center shadow-sm fade-in">
        <div class="card-body p-5">
            <i class="bi bi-inbox display-4 text-secondary"></i>
            <h5 class="mt-3">Encara no hi ha cap tasca</h5>
            <p class="text-muted">Comença creant la teva primera tasca.</p>
            <a href="<?= e(Router::url('/tasques/create')) ?>" class="btn btn-success">
                <i class="bi bi-plus-circle"></i> Crear tasca
            </a>
        </div>
    </div>
<?php else: ?>
    <div class="card shadow-sm fade-in">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-primary">
                    <tr>
                        <th style="width: 80px">ID</th>
                        <th>Nom de la tasca</th>
                        <th class="text-end" style="width: 120px">Accions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tasques as $tasca): ?>
                        <tr class="task-row">
                            <td><span class="badge text-bg-secondary"><?= e($tasca['id']) ?></span></td>
                            <td class="fw-semibold text-break"><?= e($tasca['nom']) ?></td>
                            <td class="text-end text-nowrap">
                                <a href="<?= e(Router::url('/tasques/' . $tasca['id'] . '/edit')) ?>"
                                   class="btn btn-warning btn-sm" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="<?= e(Router::url('/tasques/' . $tasca['id'] . '/delete')) ?>" method="post"
                                      class="d-inline" data-nom="<?= e($tasca['nom']) ?>"
                                      onsubmit="return confirm('Estàs segur que vols eliminar la tasca «' + this.dataset.nom + '»?');">
                                    <button type="submit" class="btn btn-danger btn-sm" title="Eliminar">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<div class="alert alert-info mt-3 mb-0 fade-in">
    <i class="bi bi-info-circle"></i>
    <strong>Total:</strong> <?= e($total) ?> <?= $total === 1 ? 'tasca registrada' : 'tasques registrades' ?>
</div>
