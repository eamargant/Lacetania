<?php
$entrades = [];
foreach ($biblioteca->getMaterials() as $material) {
    foreach ($material->obtenirHistorial() as $entrada) {
        $entrada['material'] = $material->getTitol();
        $entrades[] = $entrada;
    }
}
usort($entrades, fn($a, $b) => strcmp($b['data'], $a['data']));
?>
<h1>Auditoria</h1>

<table class="table">
    <thead>
        <tr><th>Data</th><th>Material</th><th>Acció</th><th>Detalls</th></tr>
    </thead>
    <tbody>
        <?php foreach ($entrades as $entrada): ?>
            <tr>
                <td><?= $entrada['data'] ?></td>
                <td><?= $entrada['material'] ?></td>
                <td><?= $entrada['accio'] ?></td>
                <td><?= $entrada['detalls'] ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
