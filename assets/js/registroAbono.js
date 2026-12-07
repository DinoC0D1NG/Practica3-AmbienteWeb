$(document).ready(function () {
    const CONTROLLER_URL = '/Practica3-AmbienteWeb/Controller/CompraController.php';

    function mostrarAlerta(mensaje) {
        $('#alertaMensaje')
            .removeClass('hidden')
            .text(mensaje);
    }

    function ocultarAlerta() {
        $('#alertaMensaje')
            .addClass('hidden')
            .text('');
    }

    // 1. Llenar Saldo Anterior vía Ajax al seleccionar una compra
    $('#idCompra').on('change', function () {
        ocultarAlerta();
        const idCompra = $(this).val();

        if (!idCompra) {
            $('#saldo_anterior').val('').attr('data-saldo', '0');
            $('#abono').val('').removeAttr('max');
            return;
        }

        $.ajax({
            url: CONTROLLER_URL,
            type: 'GET',
            dataType: 'json',
            data: {
                accion: 'consultarSaldo',
                idCompra: idCompra
            },
            beforeSend: function () {
                $('#saldo_anterior').val('Cargando...');
            },
            success: function (response) {
                if (response && response.ok) {
                    const saldoNum = parseFloat(response.saldo) || 0;
                    $('#saldo_anterior')
                        .val(saldoNum.toFixed(2))
                        .attr('data-saldo', saldoNum);
                    $('#abono')
                        .attr('max', saldoNum.toFixed(2))
                        .focus();
                } else {
                    $('#saldo_anterior').val('').attr('data-saldo', '0');
                    mostrarAlerta('No se pudo obtener el saldo de la compra seleccionada.');
                }
            },
            error: function () {
                $('#saldo_anterior').val('').attr('data-saldo', '0');
                mostrarAlerta('Error de comunicación con el servidor al consultar el saldo.');
            }
        });
    });

    // Recargar el saldo si la página volvió con error de validación desde PHP
    if ($('#idCompra').val()) {
        $('#idCompra').trigger('change');
    }

    // 2. Validar Abono (obligatorio, > 0 y <= Saldo Anterior) antes del submit POST
    $('#formRegistroAbono').on('submit', function (e) {
        ocultarAlerta();

        const idCompra      = $('#idCompra').val();
        const saldoAnterior = parseFloat($('#saldo_anterior').attr('data-saldo')) || 0;
        const abonoRaw      = $('#abono').val().trim();
        const abono         = parseFloat(abonoRaw);

        if (!idCompra || parseInt(idCompra, 10) <= 0) {
            e.preventDefault();
            mostrarAlerta('Debe seleccionar una compra pendiente.');
            $('#idCompra').focus();
            return;
        }

        if (abonoRaw === '' || isNaN(abono)) {
            e.preventDefault();
            mostrarAlerta('El campo Abono es obligatorio.');
            $('#abono').focus();
            return;
        }

        if (abono <= 0) {
            e.preventDefault();
            mostrarAlerta('El monto del abono debe ser mayor a 0.');
            $('#abono').focus();
            return;
        }

        if (abono > saldoAnterior) {
            e.preventDefault();
            mostrarAlerta(`El abono (${abono.toFixed(2)}) no puede superar el Saldo Anterior (${saldoAnterior.toFixed(2)}).`);
            $('#abono').focus();
            return;
        }
    });
});