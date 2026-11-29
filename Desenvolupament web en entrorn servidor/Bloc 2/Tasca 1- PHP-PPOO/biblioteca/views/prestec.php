<?php
$materialId = (int) ($_GET['material_id'] ?? 0);
$usuariId = (int) ($_GET['usuari_id'] ?? 0);

$prestec = $biblioteca->prestarMaterial($materialId, $usuariId);
$usuari = $prestec->getUsuari();
?>
<h1>Préstec</h1>

<?php foreach ($usuari->obtenirNotificacions() as $notificacio): ?>
    <p class="ok"><?= $notificacio ?></p>
<?php endforeach; ?>

<ul class="list-group">
    <li class="list-item">Material: <?= $prestec->getMaterial() ?></li>
    <li class="list-item">Usuari: <?= htmlspecialchars($usuari) ?></li>
    <li class="list-item">Data del préstec: <?= $prestec->getDataPrestec()->format('d/m/Y') ?></li>
    <li class="list-item">Data límit: <?= $prestec->getDataLimit()->format('d/m/Y') ?></li>
</ul>

<a href="index.php?page=usuari&id=<?= $usuariId ?>">Veure el perfil de l'usuari</a>
