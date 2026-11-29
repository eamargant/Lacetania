<h1>Usuaris</h1>

<table class="table">
    <thead>
        <tr><th>ID</th><th>Nom</th><th>Email</th><th>Préstecs actius</th><th>Accions</th></tr>
    </thead>
    <tbody>
        <?php foreach ($biblioteca->getUsuaris() as $usuari): ?>
            <tr>
                <td><?= $usuari->id ?></td>
                <td><?= $usuari->nom ?></td>
                <td><?= $usuari->email ?></td>
                <td><?= $usuari->getNumeroMaterialsPrestats() ?></td>
                <td>
                    <a href="index.php?page=usuari&id=<?= $usuari->id ?>">Perfil</a> |
                    <a href="index.php?page=usuari&id=<?= $usuari->id ?>&action=prestecs">Historial</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
