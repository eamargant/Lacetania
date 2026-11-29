<?php
use App\Exceptions\MaterialNoDisponibleException;
use App\Models\Usuari;

$disponible = $biblioteca->llistarDisponibles()[0]->getId();

$proves = [
    'Prestar el material 999' => fn() => $biblioteca->prestarMaterial(999, 1),
    "Prestar a l'usuari 999" => fn() => $biblioteca->prestarMaterial(1, 999),
    'Reservar una revista' => fn() => $biblioteca->reservarMaterial(5, 1),
    "Retornar el material $disponible, que no està prestat" => fn() => $biblioteca->retornarMaterial($disponible),
    'Crear un usuari amb email incorrecte' => fn() => new Usuari(50, 'Prova', 'email-incorrecte'),
];
?>
<h1>Demo: excepcions</h1>

<table class="table">
    <thead>
        <tr><th>Prova</th><th>Excepció</th><th>Missatge</th></tr>
    </thead>
    <tbody>
        <?php foreach ($proves as $descripcio => $prova): ?>
            <?php
            try {
                $prova();
                $classe = '-';
                $missatge = "No s'ha llançat cap excepció";
            } catch (MaterialNoDisponibleException $e) {
                $classe = get_class($e);
                $missatge = (string) $e;
            } catch (Exception $e) {
                $classe = get_class($e);
                $missatge = $e->getMessage();
            }
            ?>
            <tr>
                <td><?= $descripcio ?></td>
                <td><?= $classe ?></td>
                <td><?= $missatge ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
