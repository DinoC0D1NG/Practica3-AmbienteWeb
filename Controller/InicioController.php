<?php
declare(strict_types=1);

require_once __DIR__ . '/../Model/ConfigModel.php';

function EstadoConexion(): bool
{
    try {
        $connection = Conectar();
        Cerrar($connection);
        return true;
    } catch (mysqli_sql_exception $exception) {
        return false;
    }
}
