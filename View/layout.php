<?php
declare(strict_types=1);

function RenderHeader(string $titulo = 'Práctica 3 - Compras y Abonos'): void
{
    $baseUrl = '/Practica3-AmbienteWeb';
?>
<!doctype html>
<html lang="es" dir="ltr" data-color-theme="Blue_Theme" class="light selected" data-layout="vertical" data-boxed-layout="boxed" data-card="shadow">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($titulo) ?></title>
    <link rel="shortcut icon" type="image/png" href="<?= $baseUrl ?>/assets/images/logos/favicon.png" />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= $baseUrl ?>/assets/fonts/icons/tabler-icons/tabler-icons.css">
    <link rel="stylesheet" href="<?= $baseUrl ?>/assets/css/theme.css" />
</head>
<body class="DEFAULT_THEME bg-lightprimary dark:bg-darkbody">
<main>
    <div id="main-wrapper" class="flex p-5 xl:pr-0">
        <!-- Sidebar -->
        <aside id="application-sidebar-brand"
            class="hs-overlay hs-overlay-open:translate-x-0 -translate-x-full transform hidden xl:block xl:translate-x-0 xl:end-auto xl:bottom-0 fixed xl:top-5 xl:left-auto top-0 left-0 with-vertical h-screen z-[999] shrink-0 w-[270px] shadow-md xl:rounded-md rounded-none bg-white dark:bg-dark left-sidebar transition-all duration-300">
            
            <div class="p-4 flex items-center justify-between">
    <a href="<?= $baseUrl ?>/index.php" class="text-nowrap flex items-center gap-2">
        <img src="<?= $baseUrl ?>/assets/images/logos/logoIcon.svg" alt="Logo" class="h-8" />
    </a>
</div>

            <div class="scroll-sidebar px-4 mt-4" data-simplebar="">
                <nav class="w-full flex flex-col sidebar-nav">
                    <ul id="sidebarnav" class="text-dark text-sm space-y-1">
                        <li class="text-xs font-bold pb-2 uppercase text-muted">
                            <span>Menú Principal</span>
                        </li>

                        <li class="sidebar-item">
                            <a class="sidebar-link gap-3 py-2.5 px-3 rounded-md w-full flex items-center hover:text-primary hover:bg-lightprimary"
                               href="<?= $baseUrl ?>/index.php">
                                <i class="ti ti-home text-xl"></i>
                                <span>Inicio</span>
                            </a>
                        </li>

                        <li class="sidebar-item">
                            <a class="sidebar-link gap-3 py-2.5 px-3 rounded-md w-full flex items-center hover:text-primary hover:bg-lightprimary"
                               href="<?= $baseUrl ?>/View/consulta.php">
                                <i class="ti ti-list-details text-xl"></i>
                                <span>Consulta</span>
                            </a>
                        </li>

                        <li class="sidebar-item">
                            <a class="sidebar-link gap-3 py-2.5 px-3 rounded-md w-full flex items-center hover:text-primary hover:bg-lightprimary"
                               href="<?= $baseUrl ?>/View/registro.php">
                                <i class="ti ti-cash text-xl"></i>
                                <span>Registro</span>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </aside>

        <!-- Contenido Principal -->
        <div class="w-full page-wrapper xl:px-6 px-0">
            <div class="container full-container max-w-full">
                <!-- Header Superior -->
                <header class="bg-white dark:bg-dark rounded-md shadow-md py-4 px-6 mb-6 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <button type="button" class="xl:hidden text-dark text-xl" data-hs-overlay="#application-sidebar-brand">
                            <i class="ti ti-menu-2"></i>
                        </button>
                        <h2 class="text-base font-semibold text-dark dark:text-white">
                            Control de Compras y Abonos
                        </h2>
                    </div>
                    <span class="text-xs font-medium px-3 py-1 rounded-full bg-lightprimary text-primary">
                        Práctica #3
                    </span>
                </header>

                <!-- Aquí entra el contenido de cada vista -->
                <div class="space-y-6">
<?php
}

function RenderFooter(): void
{
    $baseUrl = '/Practica3-AmbienteWeb';
?>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- jQuery para Ajax (Compañero 4) -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<!-- Scripts del template TailwindAdmin -->
<script src="<?= $baseUrl ?>/assets/js/vendor.min.js"></script>
<script src="<?= $baseUrl ?>/assets/js/theme/app.init.js"></script>
<script src="<?= $baseUrl ?>/assets/js/theme/app.min.js"></script>
<script src="<?= $baseUrl ?>/assets/js/theme.js"></script>
</body>
</html>
<?php
}