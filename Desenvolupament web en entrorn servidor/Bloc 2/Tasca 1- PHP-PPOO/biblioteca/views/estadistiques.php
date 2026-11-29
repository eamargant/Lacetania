<?php $stats = $biblioteca->obtenirEstadistiques(); ?>
<h1>Estadístiques</h1>

<div class="stats-grid">
    <div class="stat-card">
        <h3>Total materials</h3>
        <span class="number"><?= $stats['total'] ?></span>
    </div>
    <div class="stat-card">
        <h3>Disponibles</h3>
        <span class="number"><?= $stats['disponibles'] ?></span>
    </div>
    <div class="stat-card">
        <h3>Prestats</h3>
        <span class="number"><?= $stats['prestats'] ?></span>
    </div>
    <div class="stat-card">
        <h3>Reservats</h3>
        <span class="number"><?= $stats['reservats'] ?></span>
    </div>
    <div class="stat-card">
        <h3>Multes pendents</h3>
        <span class="number"><?= number_format($stats['multesPendents'], 2, ',', '.') ?> €</span>
    </div>
</div>

<h2>Per tipus</h2>
<div class="stats-grid">
    <?php foreach ($stats['perTipus'] as $tipus => $quantitat): ?>
        <div class="stat-card">
            <h3><?= $tipus ?></h3>
            <span class="number"><?= $quantitat ?></span>
        </div>
    <?php endforeach; ?>
</div>
