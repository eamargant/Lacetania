<?php
use App\Exceptions\MaterialNoTrobatException;
use App\Interfaces\Reservable;
use App\Models\DVD;
use App\Models\Llibre;
use App\Models\Revista;

$id = (int) ($_GET['id'] ?? 0);
$material = $biblioteca->cercarPerId($id)
    ?? throw new MaterialNoTrobatException("No existeix cap material amb ID $id");
?>
<h1><?= $material->getTitol() ?></h1>

<ul class="list-group">
    <li class="list-item">ID: <?= $material->getId() ?></li>
    <li class="list-item">Tipus: <?= $material->getTipus() ?></li>
    <li class="list-item">Autor: <?= $material->getAutor() ?></li>
    <li class="list-item">Any: <?= $material->getAnyPublicacio() ?></li>
    <?php if ($material instanceof Llibre): ?>
        <li class="list-item">Pàgines: <?= $material->getNumeroPagines() ?></li>
    <?php elseif ($material instanceof Revista): ?>
        <li class="list-item">Edició: <?= $material->getNumeroEdicio() ?></li>
    <?php elseif ($material instanceof DVD): ?>
        <li class="list-item">Durada: <?= $material->getDuracioFormatada() ?></li>
    <?php endif; ?>
    <li class="list-item">Estat: <?= $material->isDisponible() ? 'Disponible' : 'Prestat' ?></li>
    <?php if ($material instanceof Reservable): ?>
        <li class="list-item">Reservat per: <?= $material->getUsuariReserva() ?? 'Ningú' ?></li>
    <?php endif; ?>
</ul>

<h2>Accions</h2>
<form action="index.php">
    <input type="hidden" name="page" value="prestec">
    <input type="hidden" name="material_id" value="<?= $material->getId() ?>">
    <select name="usuari_id">
        <?php foreach ($biblioteca->getUsuaris() as $usuari): ?>
            <option value="<?= $usuari->id ?>"><?= $usuari->nom ?></option>
        <?php endforeach; ?>
    </select>
    <button type="submit">Prestar</button>
</form>

<form action="index.php">
    <input type="hidden" name="page" value="reserva">
    <input type="hidden" name="material_id" value="<?= $material->getId() ?>">
    <select name="usuari_id">
        <?php foreach ($biblioteca->getUsuaris() as $usuari): ?>
            <option value="<?= $usuari->id ?>"><?= $usuari->nom ?></option>
        <?php endforeach; ?>
    </select>
    <button type="submit">Reservar</button>
</form>

<?php if (!$material->isDisponible()): ?>
    <p><a href="index.php?page=retorn&material_id=<?= $material->getId() ?>">Retornar el material</a></p>
<?php endif; ?>

<h2>Historial d'auditoria</h2>
<table class="table">
    <thead>
        <tr><th>Data</th><th>Acció</th><th>Detalls</th></tr>
    </thead>
    <tbody>
        <?php foreach ($material->obtenirHistorial() as $entrada): ?>
            <tr>
                <td><?= $entrada['data'] ?></td>
                <td><?= $entrada['accio'] ?></td>
                <td><?= $entrada['detalls'] ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
