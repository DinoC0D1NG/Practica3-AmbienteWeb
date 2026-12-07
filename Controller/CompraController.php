<?php
declare(strict_types=1);

require_once __DIR__ . '/../Model/CompraModel.php';

function ObtenerProductosController(): array
{
    return ListarProductosModel();
}

function ObtenerComprasPendientesController(): array
{
    return ListarComprasPendientesModel();
}

// 1. Endpoint Ajax para obtener el Saldo Anterior al cambiar el dropdown
if (isset($_GET['accion']) && $_GET['accion'] === 'consultarSaldo') {
    header('Content-Type: application/json; charset=utf-8');
    $idCompra = isset($_GET['idCompra']) ? (int)$_GET['idCompra'] : 0;

    if ($idCompra <= 0) {
        echo json_encode(['ok' => false, 'saldo' => 0]);
        exit;
    }

    $info = ConsultarSaldoModel($idCompra);
    if ($info) {
        echo json_encode([
            'ok' => true,
            'saldo' => (float)$info['Saldo'],
            'estado' => $info['Estado']
        ]);
    } else {
        echo json_encode(['ok' => false, 'saldo' => 0]);
    }
    exit;
}

// 2. Procesar el submit del formulario de Registro y redirigir a Consulta
$errorRegistro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btnAbonar'])) {
    $idCompra = isset($_POST['idCompra']) ? (int)$_POST['idCompra'] : 0;
    $monto = isset($_POST['abono']) ? (float)$_POST['abono'] : 0.0;

    if ($idCompra <= 0) {
        $errorRegistro = 'Debe seleccionar una compra pendiente.';
    } elseif ($monto <= 0) {
        $errorRegistro = 'El monto del abono debe ser mayor a cero.';
    } else {
        $resultado = RegistrarAbonoModel($idCompra, $monto);
        if ($resultado['ok']) {
            // Redirección exigida por el enunciado al registrar el abono
            header('Location: /Practica3-AmbienteWeb/View/consulta.php?exito=1');
            exit;
        } else {
            $errorRegistro = $resultado['mensaje'];
        }
    }
}