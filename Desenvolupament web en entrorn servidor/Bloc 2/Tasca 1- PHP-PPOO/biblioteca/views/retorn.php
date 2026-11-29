<?php
$materialId = (int) ($_GET['material_id'] ?? 0);

$multa = $biblioteca->retornarMaterial($materialId);
$material = $biblioteca->cercarPerId($materialId);
?>
<h1>Retorn</h1>

<p class="ok">Material retornat: <?= $material ?></p>

<?php if ($multa > 0): ?>
    <p class="error">Multa per retard: <?= number_format($multa, 2, ',', '.') ?> €</p>
<?php else: ?>
    <p>Retornat a temps, sense multa.</p>
<?php endif; ?>

<a href="index.php?page=prestecs">Tornar als préstecs</a>
