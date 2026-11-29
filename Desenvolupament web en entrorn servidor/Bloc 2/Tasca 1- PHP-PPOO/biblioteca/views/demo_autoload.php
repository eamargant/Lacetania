<?php
$deApp = fn(array $noms) => array_filter($noms, fn($nom) => str_starts_with($nom, 'App\\'));

$classes = $deApp(get_declared_classes());
$interficies = $deApp(get_declared_interfaces());
$traits = $deApp(get_declared_traits());
?>
<h1>Demo: autoload PSR-4</h1>

<p>Classes del namespace App\ que Composer ha carregat en aquesta petició:</p>

<h2>Classes</h2>
<ul class="list-group">
    <?php foreach ($classes as $classe): ?>
        <li class="list-item"><?= $classe ?></li>
    <?php endforeach; ?>
</ul>

<h2>Interfícies</h2>
<ul class="list-group">
    <?php foreach ($interficies as $interficie): ?>
        <li class="list-item"><?= $interficie ?></li>
    <?php endforeach; ?>
</ul>

<h2>Traits</h2>
<ul class="list-group">
    <?php foreach ($traits as $trait): ?>
        <li class="list-item"><?= $trait ?></li>
    <?php endforeach; ?>
</ul>
