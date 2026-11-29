<?php
use App\Interfaces\Reservable;

$type = $_GET['type'] ?? '';

$materials = match ($type) {
    'llibre' => $biblioteca->getLlibres(),
    'revista' => $biblioteca->getRevistes(),
    'dvd' => $biblioteca->getDVDs(),
    default => $biblioteca->getMaterials(),
};
?>
<h1>Materials</h1>

<p>
    <a href="index.php?page=materials">Tots</a> |
    <a href="index.php?page=materials&type=llibre">Llibres</a> |
    <a href="index.php?page=materials&type=revista">Revistes</a> |
    <a href="index.php?page=materials&type=dvd">DVDs</a>
</p>

<table class="table">
    <thead>
        <tr><th>ID</th><th>Tipus</th><th>Títol</th><th>Autor</th><th>Any</th><th>Estat</th><th>Accions</th></tr>
    </thead>
    <tbody>
        <?php foreach ($materials as $material): ?>
            <tr>
                <td><?= $material->getId() ?></td>
                <td><?= $material->getTipus() ?></td>
                <td><?= $material->getTitol() ?></td>
                <td><?= $material->getAutor() ?></td>
                <td><?= $material->getAnyPublicacio() ?></td>
                <td>
                    <?= $material->isDisponible() ? 'Disponible' : 'Prestat' ?>
                    <?= $material instanceof Reservable && $material->estaReservat() ? '(reservat)' : '' ?>
                </td>
                <td><a href="index.php?page=material&id=<?= $material->getId() ?>">Veure</a></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
