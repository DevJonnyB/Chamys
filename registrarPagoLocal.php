<?php
session_start();
header('Content-Type: text/html; charset=utf-8');
mb_internal_encoding('UTF-8');
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta http-equiv="content-type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ChamyBurguer</title>
    <link rel="stylesheet" href="styles\pago.css">
    <script src="scripts\funcionesPago.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
</head>
<body>
    <header>
        <h2>CHAMY'S CAFE & RESTAURANT</h2>
    </header>

    <div class="paso">
        <h3>¿Cuál fue su método de pago?</h3>
    </div>

    <form action="completar.php" method="post" enctype="multipart/form-data" onsubmit="return validarMetodoLocal()" >
        <div class="cuadro">
            <div class="tituloTipo">
                <label for="transferencia">
                    <p id="titulo">Transferencia</p>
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
                <h5 class='entregar'>Cliente: </h5>
                <input type="text" name='nombre' placeholder='Introduce tu nombre'>
            </div>
            <div class='final'>
            <h5 id="precioTotal">
                <?php 
                    $precioTotal = $_SESSION['precio'];
                    if ($_SESSION['isButton'] == 'Si')
                        echo "Su total fue: <br> $precioTotal";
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