<?php
/**
 * Vista: formulari de creació (GET /tasques/create).
 *
 * @var string      $nom   Valor escrit anteriorment (si la validació ha fallat).
 * @var string|null $error Missatge d'error del camp nom.
 */
?>
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="<?= e(Router::url('/')) ?>"><i class="bi bi-house-door-fill"></i> Inici</a></li>
        <li class="breadcrumb-item"><a href="<?= e(Router::url('/tasques')) ?>">Tasques</a></li>
        <li class="breadcrumb-item active" aria-current="page">Nova tasca</li>
    </ol>
</nav>

<h2 class="h4"><i class="bi bi-plus-circle text-success"></i> Nova tasca</h2>
<p class="text-muted small">Afegeix una nova tasca a la llista</p>

<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card shadow-sm fade-in">
            <div class="card-header bg-success text-white">
                <i class="bi bi-clipboard-plus"></i> Informació de la tasca
            </div>
            <div class="card-body">
                <form action="<?= e(Router::url('/tasques')) ?>" method="post" novalidate>
                    <div class="mb-3">
                        <label for="nom" class="form-label">
                            <i class="bi bi-tag"></i> Nom de la tasca <span class="text-danger">*</span>
                        </label>
                        <input type="text" id="nom" name="nom" maxlength="<?= Validator::NOM_MAX ?>"
                               class="form-control <?= $error ? 'is-invalid' : '' ?>"
                               placeholder="Escriu el nom de la tasca..." value="<?= e($nom) ?>" autofocus>
                        <?php if ($error): ?>
                            <div class="invalid-feedback"><?= e($error) ?></div>
                        <?php endif; ?>
                        <div class="form-text">Màxim <?= Validator::NOM_MAX ?> caràcters.</div>
                    </div>
                    <div class="d-flex justify-content-end gap-2">
                        <a href="<?= e(Router::url('/tasques')) ?>" class="btn btn-secondary">
                            <i class="bi bi-x-circle"></i> Cancel·lar
                        </a>
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-check-circle"></i> Guardar tasca
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
