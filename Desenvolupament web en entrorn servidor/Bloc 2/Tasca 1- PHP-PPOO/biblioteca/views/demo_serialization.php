<?php
use App\Models\Usuari;

$usuari = new Usuari(99, 'Usuari Demo', 'demo@mail.com');
$usuari->afegirNotificacio('Notificació de prova 1');
$usuari->afegirNotificacio('Notificació de prova 2');

$serialitzat = serialize($usuari);
$recuperat = unserialize($serialitzat);
?>
<h1>Demo: serialització</h1>

<p>Usuari original amb 2 notificacions: <?= htmlspecialchars($usuari) ?></p>

<h2>serialize($usuari)</h2>
<pre><?= htmlspecialchars(str_replace("\0", '*', $serialitzat)) ?></pre>

<ul class="list-group">
    <li class="list-item">Conté "notificacions"? <?= str_contains($serialitzat, 'notificacions') ? 'Sí' : 'No' ?></li>
    <li class="list-item">Notificacions després d'unserialize(): <?= count($recuperat->obtenirNotificacions()) ?></li>
    <li class="list-item">Usuari recuperat: <?= htmlspecialchars($recuperat) ?></li>
</ul>
