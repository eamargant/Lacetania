<?php
use App\Exceptions\UsuariNoTrobatException;

$id = (int) ($_GET['id'] ?? 0);
$usuari = $biblioteca->cercarUsuari($id)
    ?? throw new UsuariNoTrobatException("No existeix cap usuari amb ID $id");
$action = $_GET['action'] ?? '';
?>
<h1><?= $usuari->nom ?></h1>

<ul class="list-group">
    <li class="list-item">ID: <?= $usuari->id ?></li>
    <li class="list-item">Email: <?= $usuari->email ?></li>
    <li class="list-item">Data de registre: <?= $usuari->dataRegistre->format('d/m/Y') ?></li>
    <li class="list-item">Préstecs actius: <?= $usuari->getNumeroMaterialsPrestats() ?></li>
</ul>

<?php if ($action === 'prestecs'): ?>
    <h2>Historial de préstecs</h2>
    <table class="table">
        <thead>
            <tr><th>Material</th><th>Data préstec</th><th>Data retorn</th><th>Multa</th></tr>
        </thead>
        <tbody>
            <?php foreach ($biblioteca->llistarPrestecsUsuari($id) as $prestec): ?>
                <tr>
                    <td><?= $prestec->getMaterial()->getTitol() ?></td>
                    <td><?= $prestec->getDataPrestec()->format('d/m/Y') ?></td>
                    <td><?= $prestec->getDataRetorn()?->format('d/m/Y') ?? 'Actiu' ?></td>
                    <td><?= number_format($prestec->calcularMulta(), 2, ',', '.') ?> €</td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <a href="index.php?page=usuari&id=<?= $id ?>">Veure préstecs actius</a>
<?php else: ?>
    <h2>Préstecs actius</h2>
    <table class="table">
        <thead>
            <tr><th>ID</th><th>Tipus</th><th>Títol</th><th>Accions</th></tr>
        </thead>
        <tbody>
            <?php foreach ($usuari->getMaterialsPrestats() as $material): ?>
                <tr>
                    <td><?= $material->getId() ?></td>
                    <td><?= $material->getTipus() ?></td>
                    <td><?= $material->getTitol() ?></td>
                    <td><a href="index.php?page=retorn&material_id=<?= $material->getId() ?>">Retornar</a></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <a href="index.php?page=usuari&id=<?= $id ?>&action=prestecs">Veure historial de préstecs</a>
<?php endif; ?>
