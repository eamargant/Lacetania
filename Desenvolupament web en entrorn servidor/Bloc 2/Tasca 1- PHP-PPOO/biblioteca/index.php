<?php
require_once __DIR__ . '/vendor/autoload.php';

use App\Data\DataGenerator;
use App\Exceptions\MaterialNoDisponibleException;

session_start();

$page = $_GET['page'] ?? 'inici';

if ($page === 'reset') {
    session_destroy();
    header('Location: index.php');
    exit;
}

if (!isset($_SESSION['biblioteca'])) {
    $_SESSION['biblioteca'] = DataGenerator::crear();
}

$biblioteca = $_SESSION['biblioteca'];
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <title><?= $biblioteca->getNom() ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f4f4f4; }
        .navbar { background: #2c3e50; padding: 12px; }
        .navbar a { color: white; text-decoration: none; margin-right: 15px; }
        main { max-width: 1000px; margin: 20px auto; background: white; padding: 20px; }
        .table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .table th, .table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        .table th { background: #eee; }
        .list-group { list-style: none; padding: 0; }
        .list-item { padding: 8px; border-bottom: 1px solid #ddd; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px; margin-bottom: 20px; }
        .stat-card { background: #ecf0f1; padding: 15px; text-align: center; }
        .stat-card h3 { margin: 0 0 10px; font-size: 15px; }
        .number { font-size: 28px; font-weight: bold; }
        .vencut { background: #f8d7da; }
        .error { background: #f8d7da; color: #721c24; padding: 10px; }
        .ok { background: #d4edda; color: #155724; padding: 10px; }
        form { margin-bottom: 10px; }
    </style>
</head>
<body>
<nav class="navbar">
    <a href="index.php">🏠 Inici</a>
    <a href="index.php?page=materials">📚 Materials</a>
    <a href="index.php?page=usuaris">👥 Usuaris</a>
    <a href="index.php?page=prestecs">🔄 Préstecs</a>
    <a href="index.php?page=reserves">📝 Reserves</a>
    <a href="index.php?page=estadistiques">📊 Estadístiques</a>
    <a href="index.php?page=auditoria">🗂️ Auditoria</a>
</nav>
<main>
<?php
try {
    $vista = match ($page) {
        'inici' => 'views/inici.php',
        'materials' => 'views/materials.php',
        'material' => 'views/material.php',
        'usuaris' => 'views/usuaris.php',
        'usuari' => 'views/usuari.php',
        'prestec' => 'views/prestec.php',
        'retorn' => 'views/retorn.php',
        'prestecs' => 'views/prestecs.php',
        'reserva' => 'views/reserva.php',
        'reserves' => 'views/reserves.php',
        'estadistiques' => 'views/estadistiques.php',
        'auditoria' => 'views/auditoria.php',
        'demo_magic' => 'views/demo_magic.php',
        'demo_serialization' => 'views/demo_serialization.php',
        'demo_exceptions' => 'views/demo_exceptions.php',
        'demo_autoload' => 'views/demo_autoload.php',
        default => 'views/404.php',
    };
    require $vista;
} catch (MaterialNoDisponibleException $e) {
    $error = (string) $e;
    require 'views/error.php';
} catch (Exception $e) {
    $error = $e->getMessage();
    require 'views/error.php';
}
?>
</main>
</body>
</html>
