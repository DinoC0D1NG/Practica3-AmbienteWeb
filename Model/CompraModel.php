<?php
declare(strict_types=1);

require_once __DIR__ . '/ConfigModel.php';

function ListarProductosModel(): array
{
    $connection = Conectar();
    $productos = [];

    try {
        $result = $connection->query("CALL spListarProductos()");
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $productos[] = $row;
            }
            $result->free();
        }
        while ($connection->more_results() && $connection->next_result()) {
            // Limpia resultados pendientes de CALL
        }
    } finally {
        Cerrar($connection);
    }

    return $productos;
}

function ListarComprasPendientesModel(): array
{
    $connection = Conectar();
    $pendientes = [];

    try {
        $result = $connection->query("CALL spListarComprasPendientes()");
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $pendientes[] = $row;
            }
            $result->free();
        }
        while ($connection->more_results() && $connection->next_result()) {
        }
    } finally {
        Cerrar($connection);
    }

    return $pendientes;
}

function ConsultarSaldoModel(int $idCompra): ?array
{
    $connection = Conectar();
    $dato = null;

    try {
        $stmt = $connection->prepare("CALL spConsultarSaldo(?)");
        $stmt->bind_param("i", $idCompra);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result) {
            $dato = $result->fetch_assoc() ?: null;
            $result->free();
        }
        $stmt->close();

        while ($connection->more_results() && $connection->next_result()) {
        }
    } finally {
        Cerrar($connection);
    }

    return $dato;
}

function RegistrarAbonoModel(int $idCompra, float $monto): array
{
    $connection = Conectar();

    try {
        $stmt = $connection->prepare("CALL spRegistrarAbono(?, ?)");
        $stmt->bind_param("id", $idCompra, $monto);
        $stmt->execute();
        $result = $stmt->get_result();

        $respuesta = $result ? $result->fetch_assoc() : [];
        if ($result) {
            $result->free();
        }
        $stmt->close();

        while ($connection->more_results() && $connection->next_result()) {
        }

        return [
            'ok' => true,
            'data' => $respuesta
        ];
    } catch (mysqli_sql_exception $e) {
        return [
            'ok' => false,
            'mensaje' => $e->getMessage()
        ];
    } finally {
        Cerrar($connection);
    }
}