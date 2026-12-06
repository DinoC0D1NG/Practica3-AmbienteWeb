<?php
declare(strict_types=1);

require_once __DIR__ . '/Controller/InicioController.php';
$databaseReady = EstadoConexion();
http_response_code($databaseReady ? 200 : 503);
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Práctica 3 - Compras y abonos</title>
</head>
<body>
    <main>
        <h1>Práctica 3: compras y abonos</h1>
        <p>Base MVC inicial para el módulo de compras.</p>
        <p>Conexión a <code>practicas13</code>:
            <strong><?= $databaseReady ? 'disponible' : 'no disponible' ?></strong>
        </p>
    </main>
</body>
</html>
