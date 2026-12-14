<?php
/**
 * Vista: pàgina 404 (ruta inexistent o tasca que no existeix).
 */
?>
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card border-danger shadow-sm fade-in">
            <div class="card-header bg-danger text-white fw-semibold">
                <i class="bi bi-exclamation-triangle"></i> 404 - Pàgina no trobada
            </div>
            <div class="card-body text-center p-4">
                <i class="bi bi-question-circle display-4 text-secondary"></i>
                <h4 class="mt-3">Ups! Aquesta pàgina no existeix</h4>
                <p class="text-muted">
                    La pàgina que cerques pot haver estat eliminada, canviada de nom o no estar disponible temporalment.
                </p>
                <div class="d-flex flex-wrap gap-2 justify-content-center mb-4">
                    <a href="<?= e(Router::url('/')) ?>" class="btn btn-primary">
                        <i class="bi bi-house-door"></i> Tornar a l'inici
                    </a>
                    <a href="<?= e(Router::url('/tasques')) ?>" class="btn btn-outline-primary">
                        <i class="bi bi-list-ul"></i> Veure tasques
                    </a>
                </div>
                <div class="bg-light rounded p-3 text-start small mx-auto" style="max-width: 360px">
                    <p class="fw-semibold mb-2 text-center"><i class="bi bi-lightbulb"></i> Què pots fer?</p>
                    <ul class="list-unstyled mb-0">
                        <li><i class="bi bi-check2 text-success"></i> Comprova que l'URL sigui correcta</li>
                        <li><i class="bi bi-check2 text-success"></i> Torna a la pàgina principal</li>
                        <li><i class="bi bi-check2 text-success"></i> Explora les tasques disponibles</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
