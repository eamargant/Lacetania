<?php
$materialId = (int) ($_GET['material_id'] ?? 0);
$usuariId = (int) ($_GET['usuari_id'] ?? 0);

$biblioteca->reservarMaterial($materialId, $usuariId);
$material = $biblioteca->cercarPerId($materialId);
?>
<h1>Reserva</h1>

<p class="ok">S'ha reservat "<?= $material->getTitol() ?>" per a <?= $material->getUsuariReserva() ?>.</p>

<a href="index.php?page=reserves">Veure les reserves</a>
