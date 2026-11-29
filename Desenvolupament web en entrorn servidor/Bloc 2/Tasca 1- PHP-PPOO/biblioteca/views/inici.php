<?php $stats = $biblioteca->obtenirEstadistiques(); ?>
<h1><?= $biblioteca->getNom() ?></h1>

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
        <h3>Usuaris</h3>
        <span class="number"><?= count($biblioteca->getUsuaris()) ?></span>
    </div>
</div>

<h2>Demostracions tècniques</h2>
<ul class="list-group">
    <li class="list-item"><a href="index.php?page=demo_magic">Mètodes màgics</a></li>
    <li class="list-item"><a href="index.php?page=demo_serialization">Serialització</a></li>
    <li class="list-item"><a href="index.php?page=demo_exceptions">Excepcions</a></li>
    <li class="list-item"><a href="index.php?page=demo_autoload">Autoload</a></li>
    <li class="list-item"><a href="index.php?page=reset">Reiniciar les dades</a></li>
</ul>
