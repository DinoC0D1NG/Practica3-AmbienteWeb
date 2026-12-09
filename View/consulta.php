<?php
declare(strict_types=1);

include_once __DIR__ . '/layout.php';
include_once __DIR__ . '/../Controller/CompraController.php';

try {
    $productos = ObtenerProductosController();
} catch (mysqli_sql_exception $excepcion) {
    $productos = null;
}

RenderHeader('Consulta de Compras');
?>

<div class="card">
    <div class="card-body">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
            <h1 class="card-title">Consultar compras</h1>

            <form method="get" action="consulta.php">
                <button type="submit" class="btn-outline-primary cursor-pointer">
                    Actualizar consulta
                </button>
            </form>
        </div>

        <?php if (($_GET['exito'] ?? '') === '1'): ?>
            <p class="p-4 mb-4 rounded-md bg-lightsuccess text-successemphasis text-sm" role="status">
                ¡El abono se registró exitosamente!
            </p>
        <?php endif; ?>

        <?php if ($productos === null): ?>
            <p class="p-4 rounded-md bg-lighterror text-erroremphasis text-sm" role="alert">
                No se pudo cargar la consulta. Porfavor actualice la página.
            </p>
        <?php else: ?>
            <div class="overflow-x-auto rounded-md border border-bordergray">
                <table class="w-full text-sm text-left">
                    <thead class="bg-lightprimary text-dark">
                        <tr>
                            <th scope="col" class="px-4 py-3 whitespace-nowrap">Código Compra</th>
                            <th scope="col" class="px-4 py-3">Descripción</th>
                            <th scope="col" class="px-4 py-3 text-right">Precio</th>
                            <th scope="col" class="px-4 py-3 text-right">Saldo</th>
                            <th scope="col" class="px-4 py-3 text-center">Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($productos)): ?>
                            <tr>
                                <td colspan="5" class="px-4 py-3 text-center text-bodytext">
                                    No hay compras registradas.
                                </td>
                            </tr>
                        <?php endif; ?>

                        <?php foreach ($productos as $producto): ?>
                            <?php
                            $estado = (string) ($producto['Estado'] ?? 'Sin estado');
                            $claseEstado = 'bg-lightgray text-dark';

                            if (strcasecmp($estado, 'Pendiente') === 0) {
                                $claseEstado = 'bg-lightwarning text-warningemphasis';
                            } elseif (strcasecmp($estado, 'Cancelado') === 0) {
                                $claseEstado = 'bg-lighterror text-erroremphasis';
                            }
                            ?>
                            <tr class="border-t border-bordergray text-dark">
                                <td class="px-4 py-3 font-semibold">
                                    <?= htmlspecialchars((string) $producto['Id_Compra']) ?>
                                </td>
                                <td class="px-4 py-3">
                                    <?= htmlspecialchars((string) ($producto['Descripcion'] ?? '—')) ?>
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <?= $producto['Precio'] === null ? '—' : '₡' . htmlspecialchars((string) $producto['Precio']) ?>
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <?= $producto['Saldo'] === null ? '—' : '₡' . htmlspecialchars((string) $producto['Saldo']) ?>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold <?= $claseEstado ?>">
                                        <?= htmlspecialchars($estado) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php RenderFooter(); ?>