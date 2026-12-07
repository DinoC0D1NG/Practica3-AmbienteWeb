<?php

require_once __DIR__ . '/layout.php';
require_once __DIR__ . '/../Controller/CompraController.php';

$comprasPendientes = ObtenerComprasPendientesController();

RenderHeader('Registro de Abonos'); ?>


<div class="container mx-auto py-5 flex items-center justify-center">
    <div class="w-full max-w-lg">
        <div class="card">
            <div class="card-body">

                <div class="mb-6">
                    <h5 class="card-title mb-1">Registrar Abono a Compra</h5>
                    <p class="card-subtitle">Seleccione una compra pendiente e ingrese el monto del abono.</p>
                </div>

                <!-- Alerta de error desde el servidor (PHP) -->
                <?php if (!empty($errorRegistro)): ?>
                    <div class="p-4 mb-4 rounded-md border border-s-4 bg-lighterror border-error text-erroremphasis text-sm font-medium" role="alert">
                        <?= htmlspecialchars($errorRegistro) ?>
                    </div>
                <?php endif; ?>

                <!-- Alerta de validación en cliente (JS) -->
                <div id="alertaMensaje"
                     class="hidden p-4 mb-4 rounded-md border border-s-4 bg-lighterror border-error text-erroremphasis text-sm font-medium"
                     role="alert"></div>

                <form id="formRegistroAbono" method="POST" action="" novalidate>

                    <!-- Dropdown cargado con compras en Pendiente -->
                    <div class="mb-4">
                        <label for="idCompra" class="block text-sm font-semibold text-dark mb-2">
                            Compra Pendiente
                        </label>
                        <select class="form-control w-full text-link" id="idCompra" name="idCompra" required>
                            <option value="">-- Seleccione una compra pendiente --</option>
                            <?php foreach ($comprasPendientes as $compra): ?>
                                <option value="<?= htmlspecialchars((string)$compra['Id_Compra']) ?>"
                                    <?= (isset($_POST['idCompra']) && (int)$_POST['idCompra'] === (int)$compra['Id_Compra']) ? 'selected' : '' ?>>
                                    Compra #<?= htmlspecialchars((string)$compra['Id_Compra']) ?> - <?= htmlspecialchars((string)$compra['Descripcion']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Campo de solo lectura del Saldo Anterior -->
                    <div class="mb-4">
                        <label for="saldo_anterior" class="block text-sm font-semibold text-dark mb-2">
                            Saldo Anterior
                        </label>
                        <div class="flex items-center w-full rounded-md border border-bordergray overflow-hidden">
                            <span class="px-3 py-2 bg-lightgray text-link font-semibold text-sm border-r border-bordergray">
                                ₡
                            </span>
                            <input type="text"
                                   id="saldo_anterior"
                                   name="saldo_anterior"
                                   placeholder="0.00"
                                   data-saldo="0"
                                   readonly
                                   class="w-full px-3 py-2 text-sm bg-gray-100 text-darkgray font-medium cursor-not-allowed border-none no-focus">
                        </div>
                    </div>

                    <!-- Campo para el Abono -->
                    <div class="mb-6">
                        <label for="abono" class="block text-sm font-semibold text-dark mb-2">
                            Monto a Abonar
                        </label>
                        <div class="flex items-center w-full rounded-md border border-bordergray overflow-hidden">
                            <span class="px-3 py-2 bg-lightgray text-link font-semibold text-sm border-r border-bordergray">
                                ₡
                            </span>
                            <input type="number"
                                   id="abono"
                                   name="abono"
                                   step="0.01"
                                   min="0.01"
                                   placeholder="Ingrese el monto del abono"
                                   required
                                   class="w-full px-3 py-2 text-sm bg-white text-dark border-none">
                        </div>
                    </div>

                    <!-- Botones -->
                    <div class="flex items-center justify-between gap-3 mt-6">
                        <a href="/Practica3-AmbienteWeb/View/consulta.php" class="btn-outline-primary">
                            Ver Consulta
                        </a>
                        <button type="submit"
                                id="btnAbonar"
                                name="btnAbonar"
                                value="1"
                                class="btn cursor-pointer">
                            Abonar
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="../assets/js/registroAbono.js"></script>            

<?php RenderFooter(); ?>

