<?php
/**
 * Vista: formulari d'edició (GET /tasques/{id}/edit).
 *
 * @var array{id:int, nom:string} $tasca Tasca que s'edita.
 * @var string      $nom   Valor actual del camp (o l'escrit si la validació ha fallat).
 * @var string|null $error Missatge d'error del camp nom.
 */
?>
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= e(Router::url('/')) ?>"><i class="bi bi-house-door-fill"></i> Inici</a></li>
        <li class="breadcrumb-item"><a href="<?= e(Router::url('/tasques')) ?>">Tasques</a></li>
        <li class="breadcrumb-item active" aria-current="page">Editar tasca #<?= e($tasca['id']) ?></li>
    </ol>
</nav>

<h2 class="h4"><i class="bi bi-pencil text-warning"></i> Editar tasca</h2>
<p class="text-muted small">Modifica la informació de la tasca</p>

<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card shadow-sm fade-in">
            <div class="card-header bg-warning">
                <i class="bi bi-pencil-square"></i> Tasca #<?= e($tasca['id']) ?>
            </div>
            <div class="card-body">
                <form action="<?= e(Router::url('/tasques/' . $tasca['id'])) ?>" method="post" novalidate>
                    <div class="mb-3">
                        <label for="nom" class="form-label">
                            <i class="bi bi-tag"></i> Nom de la tasca <span class="text-danger">*</span>
                        </label>
                        <input type="text" id="nom" name="nom" maxlength="<?= Validator::NOM_MAX ?>"
                               class="form-control <?= $error ? 'is-invalid' : '' ?>"
                               value="<?= e($nom) ?>" autofocus>
                        <?php if ($error): ?>
                            <div class="invalid-feedback"><?= e($error) ?></div>
                        <?php endif; ?>
                        <div class="form-text">Màxim <?= Validator::NOM_MAX ?> caràcters.</div>
                    </div>
                    <div class="d-flex justify-content-end gap-2">
                        <a href="<?= e(Router::url('/tasques')) ?>" class="btn btn-secondary">
                            <i class="bi bi-x-circle"></i> Cancel·lar
                        </a>
                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-check-circle"></i> Actualitzar tasca
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
