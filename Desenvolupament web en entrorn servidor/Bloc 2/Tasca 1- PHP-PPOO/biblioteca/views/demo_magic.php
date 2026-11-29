<?php
use App\Exceptions\EmailInvalidException;

$usuari = $biblioteca->cercarUsuari(1);
$material = $biblioteca->cercarPerId(1);
?>
<h1>Demo: mètodes màgics</h1>

<h2>__toString</h2>
<ul class="list-group">
    <li class="list-item">Material: <?= $material ?></li>
    <li class="list-item">Usuari: <?= htmlspecialchars($usuari) ?></li>
</ul>

<h2>__call (Biblioteca)</h2>
<ul class="list-group">
    <li class="list-item">getNom(): <?= $biblioteca->getNom() ?></li>
    <li class="list-item">getLlibres(): <?= count($biblioteca->getLlibres()) ?> llibres</li>
    <li class="list-item">getRevistes(): <?= count($biblioteca->getRevistes()) ?> revistes</li>
    <li class="list-item">getDVDs(): <?= count($biblioteca->getDVDs()) ?> DVDs</li>
    <li class="list-item">getMaterials(): <?= count($biblioteca->getMaterials()) ?> materials</li>
    <li class="list-item">getUsuaris(): <?= count($biblioteca->getUsuaris()) ?> usuaris</li>
    <li class="list-item">metodeInexistent():
        <?php
        try {
            $biblioteca->metodeInexistent();
        } catch (BadMethodCallException $e) {
            echo 'BadMethodCallException → ' . $e->getMessage();
        }
        ?>
    </li>
</ul>

<h2>__get (Usuari)</h2>
<ul class="list-group">
    <li class="list-item">$usuari->nom: <?= $usuari->nom ?></li>
    <li class="list-item">$usuari->email: <?= $usuari->email ?></li>
    <li class="list-item">$usuari->dataRegistre: <?= $usuari->dataRegistre->format('d/m/Y H:i') ?></li>
    <li class="list-item">$usuari->notificacions: <?= var_export($usuari->notificacions, true) ?></li>
</ul>

<h2>__set (Usuari)</h2>
<ul class="list-group">
    <li class="list-item">
        <?php
        $emailAntic = $usuari->email;
        $usuari->email = 'anna.nou@mail.com';
        echo "\$usuari->email = 'anna.nou@mail.com' → " . $usuari->email;
        $usuari->email = $emailAntic;
        ?>
    </li>
    <li class="list-item">
        <?php
        try {
            $usuari->nom = 'Una altra';
        } catch (LogicException $e) {
            echo "\$usuari->nom = 'Una altra' → LogicException: " . $e->getMessage();
        }
        ?>
    </li>
    <li class="list-item">
        <?php
        try {
            $usuari->email = 'email-incorrecte';
        } catch (EmailInvalidException $e) {
            echo "\$usuari->email = 'email-incorrecte' → EmailInvalidException: " . $e->getMessage();
        }
        ?>
    </li>
</ul>
