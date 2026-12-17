<?php
session_start();
header('Content-Type: text/html; charset=utf-8');
mb_internal_encoding('UTF-8');

$precioTotal = $_SESSION['precio'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta http-equiv="content-type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ChamyBurguer</title>
    <link rel="stylesheet" href="styles\ticket.css">
    <script src="scripts\funcionesPago.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
</head>
<body>
    <header>
        <h2>CHAMY'S CAFE & RESTAURANT</h2>
    </header>

    <div class="paso">
        <h3>Pedido a entregar</h3>
    </div>

    <div class="pedido">
        <div class="tituloTicket">
            <h6 id="titulo1">Su pedido</h6>
            <h6 id="titulo2">Cantidad</h6>
            <h6 id="titulo2">Importe</h6>
        </div>
        <?php
            if(isset($_SESSION['info'])) {
                $info = $_SESSION['info'];
                $alimentos = $info['alimentos'];
                $cantidades = $info['cantidades'];
                $precios = $info['precios'];

                // Obtiene el número de elementos
                $numElementos = count($alimentos);

                // Recorre cada índice
                for ($i = 0; $i < $numElementos; $i++) {
                    echo "
                    <div class='elementoTicket'>
                        <h6 class='sub1'>$alimentos[$i]</h6>
                        <h6 class='sub2'>$cantidades[$i]</h6>
                        <h6 class='sub2'>$precios[$i]</h6>
                    </div>
                    ";
                }
            }
        ?>
        <hr>
        <div class="divTotal">
            <h6 class="text">
                Total
            </h6>
            <h6 class="textTotal">
            <?php
                echo "$precioTotal";
                ?>
            </h6>
        </div>
    </div>
    <div style='display: flex; flex-direction: row;'>
        <h6>
            <?php
                $mesa = $_SESSION['mesa'];
            echo "Número de mesa: {$mesa}"
            ?>
        </h6>
    </div>
    <div style='display: flex; flex-direction: row; justify-content: end;'>
        <form action="redirec2.php" method="post" onsubmit="return confirmar()">
            <input type="submit"  value='Completar tu pedido' >
        </form>
    </div>
</body>