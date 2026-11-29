<h1>Préstecs actius</h1>

<table class="table">
    <thead>
        <tr><th>Material</th><th>Usuari</th><th>Data préstec</th><th>Dies pendents</th><th>Multa</th><th>Accions</th></tr>
    </thead>
    <tbody>
        <?php foreach ($biblioteca->llistarPrestecsActius() as $prestec): ?>
            <tr class="<?= $prestec->estaVencut() ? 'vencut' : '' ?>">
                <td><?= $prestec->getMaterial()->getTitol() ?></td>
                <td><?= $prestec->getUsuari()->nom ?></td>
                <td><?= $prestec->getDataPrestec()->format('d/m/Y') ?></td>
                <td><?= $prestec->getDiesPendents() ?><?= $prestec->estaVencut() ? ' (vençut)' : '' ?></td>
                <td><?= number_format($prestec->calcularMulta(), 2, ',', '.') ?> €</td>
                <td><a href="index.php?page=retorn&material_id=<?= $prestec->getMaterial()->getId() ?>">Retornar</a></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
