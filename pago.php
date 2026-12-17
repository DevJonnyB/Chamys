<?php
session_start();
header('Content-Type: text/html; charset=utf-8');
mb_internal_encoding('UTF-8');
if (isset($_SESSION['isActiveOrder'])) {
    if ($_SESSION['estado'] === '0') {
    echo "<script>
        var confirmMessage = 'Ya hay una orden activa, serás redirigido a tu ticket';
        var userConfirmed = confirm(confirmMessage);
        if (userConfirmed) {
            window.location.href = 'ticket.php';
        } else {
            window.location.href = 'ticket.php';
        }
    </script>";
}
}
$precioTotal = $_SESSION['precio']
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta http-equiv="content-type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ChamyBurguer</title>
    <link rel="stylesheet" href="styles\pago.css">
    <script src="scripts\funcionesPago.js"></script>
</head>
<body>
    <header>
        <h2>CHAMY'S CAFE & RESTAURANT</h2>
    </header>

    <div class="paso">
        <h3>Selecciona el método de pago</h3>
    </div>

    <form action="registrarPago.php" method="post" enctype="multipart/form-data" onsubmit="return validarMetodo()" >
        <div class="cuadro">
            <div class="tituloTipo">
                <label for="transferencia">
                    <p id="titulo">Transferencia</p>
                </label>
            </div>
            <div>
                <label for="transferencia">
                    <p id="descripcion">
                        Realice una transferencia al siguiente número de cuenta:<br>
                        XXXX-XXXX-XXXX-XXXX<br>
                        Desde su aplicación de banco realice una captura de pantalla tras completar la transferencia.<br>
                        Suba su comprobante de pago para continuar
                    </p>
                </label>
            </div>
            <div>
                <div class="seleccionInferior">
                    <input class="inputIcon" type="radio" id="transferencia" name="tipoPago" value="transferencia">
                    <label id="inputSelect" for="transferencia">
                        <p class="seleccion">
                        Seleccionar este método de pago
                        </p>
                    </label>
                    <label id="inputButton" for="transferencia">
                        <button type="button" class="botonArchivo"  onclick="seleccion()">
                            <img id="uploadIcon" src="img\upload.png" alt="Icono de envio de archivo">
                            <p>
                                Añadir archivo
                            </p>
                        </button>
                        <input type="file" id="envio" name="imagen" accept="image/png, image/jpeg, image/jpg">
                    </label>
                </div>
            </div>
        </div>
        <div class="cuadro">
            <div class="tituloTipo">
                <label for="efectivo">
                    <p id="titulo">Efectivo</p>
                </label>
            </div>
            <div>
            <label for="efectivo">
                <p id="descripcion">
                    Al llegar a la sucursal realice el pago en efectivo
                    mostrando el ticket generado al finalizar el pedido
                </p>
            </label>
            </div>
            <div>
                <div class="seleccionInferior">
                    <input class="inputIcon" type="radio" id="efectivo" name="tipoPago" value="efectivo">
                    <label id="inputSelect" for="efectivo">
                        <p class="seleccion">
                        Seleccionar este método de pago
                        </p>
                    </label>
                </div>
            </div>
        </div>
        <?php
        if ($_SESSION['entrega'] == 'local' or $_SESSION['entrega'] == 'recoger') {
            echo "
                <div class='cuadro'>
                    <div class='tituloTipo'>
                        <label for='tarjeta'>
                            <p id='titulo'>Tarjeta</p>
                        </label>
                    </div>
                    <div>
                        <label for='tarjeta'>
                            <p id='descripcion'>
                                Al llegar a la sucursal realice el pago con su tarjeta
                                mostrando el ticket generado al finalizar el pedido
                            </p>
                        </label>
                    </div>
                    <div>
                        <div class='seleccionInferior'>
                            <input class='inputIcon' type='radio' id='tarjeta' name='tipoPago' value='tarjeta'>
                            <label id='inputSelect' for='tarjeta'>
                                <p class='seleccion'>
                                Seleccionar este método de pago
                                </p>
                            </label>
                        </div>
                    </div>
                </div>
            ";
        }
        ?>
        <div class="continuar">
            <div >
                <h5 class='entregar'>Entregar a: </h5>
                <input type="text" name='nombre' placeholder='Introduce tu nombre'>
            </div>
            <div class='final'>
            <h5 id="precioTotal">
                <?php 
                    if ($_SESSION['isButton'] == 'Si')
                        echo "El total a pagar es: $precioTotal";
                    else {
                        echo "
                        <script>
                        document.getElementById('precioTotal').textContext = localStorage.getItem('precio')
                        </script>";
                    }
                ?>
            </h5>
            <input id="buttonSubmit" type="submit" name='buttonSubmit' value="Finalizar pedido">
            </div>
        </div>
      </form>

</body>