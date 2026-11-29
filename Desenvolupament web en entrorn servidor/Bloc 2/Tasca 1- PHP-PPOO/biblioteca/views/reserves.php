<h1>Reserves actives</h1>

<table class="table">
    <thead>
        <tr><th>ID</th><th>Tipus</th><th>Títol</th><th>Reservat per</th><th>Estat</th></tr>
    </thead>
    <tbody>
        <?php foreach ($biblioteca->llistarReserves() as $material): ?>
            <tr>
                <td><?= $material->getId() ?></td>
                <td><?= $material->getTipus() ?></td>
                <td><a href="index.php?page=material&id=<?= $material->getId() ?>"><?= $material->getTitol() ?></a></td>
                <td><?= $material->getUsuariReserva() ?></td>
                <td><?= $material->isDisponible() ? 'Disponible' : 'Prestat' ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
