<?php
declare(strict_types=1);

require_once __DIR__ . '/View/layout.php';

RenderHeader('Inicio - Práctica 3');
?>

<div class="card bg-white dark:bg-dark rounded-md shadow-md p-6">
    <h1 class="text-2xl font-bold text-dark dark:text-white mb-2">
        ¡Bienvenido al Sistema de Control de Compras y Abonos!
    </h1>
    <p class="text-sm text-bodytext mb-6">
        Utilice el menú lateral o los accesos directos para consultar el estado de los productos o registrar abonos parciales a compras pendientes.
    </p>

    <div class="flex flex-wrap gap-3">
        <a href="/Practica3-AmbienteWeb/View/consulta.php"
           class="btn bg-primary text-white hover:bg-primaryemphasis px-4 py-2 rounded-md text-sm font-medium">
            Ir a Consulta
        </a>
        <a href="/Practica3-AmbienteWeb/View/registro.php"
           class="btn border border-primary text-white hover:bg-primary px-4 py-2 rounded-md text-sm font-medium">
            Registrar Abono
        </a>
    </div>
</div>

<?php RenderFooter(); ?>