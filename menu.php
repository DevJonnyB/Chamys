<?php
session_start();
if (isset($_SESSION['isActiveOrder']) && isset($_SESSION['estado'])) {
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
} else if (isset($_SESSION['isActiveOrder']) && !isset($_SESSION['estado'])){
echo "<script>
var confirmMessage = 'Ya hay una orden activa, serás redirigido a tu ticket';
var userConfirmed = confirm(confirmMessage);
if (userConfirmed) {
    window.location.href = 'ticketLocal.php';
} else {
    window.location.href = 'ticketLocal.php';
}
</script>";
}
// if (isset($_SESSION['isActiveOrder'])) {
//     if ($_SESSION['isActiveOrder'] === 'Si') {
//         echo "<script>
//             var confirmMessage = 'Ya hay una orden activa, serás redirigido a escoger un método de pago';
//             var userConfirmed = confirm(confirmMessage);
//             if (userConfirmed) {
//                 window.location.href = 'pago.php';
//             } else {
//                 window.location.href = 'pago.php';
//             }
//         </script>";
//     } else if ($_SESSION['estado'] === '0') {
//         echo "<script>
//             var confirmMessage = 'Ya hay una orden activa, serás redirigido a tu ticket';
//             var userConfirmed = confirm(confirmMessage);
//             if (userConfirmed) {
//                 window.location.href = 'ticket.php';
//             } else {
//                 window.location.href = 'ticket.php';
//             }
//         </script>";
//     }
// }
header('Content-Type: text/html; charset=utf-8');
mb_internal_encoding('UTF-8');
include 'php/hamburguesas.php';
include 'php/pastas.php';
include 'php/entradas.php';
include 'php/bebidas.php';
include 'php/bebidasplus.php';
include 'php/desayunos.php';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta http-equiv="content-type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ChamyBurguer</title>
    <link rel="stylesheet" href="styles\menu.css">
    <script src="scripts\mostrarLista.js"></script>
    <script src="scripts\listaFuncionesExtendidas.js"></script>
    <script src="scripts\funcionesPago.js"></script>
</head>
<body onload="obtenerPrecioRe()">
    <header>
        <h2>CHAMY'S CAFE & RESTAURANT</h2>
    </header>
    <div class="paso">
        <h5>Selecciona su pedido</h5>
        <button id="botonMostrar" class="botonMostrar" onclick="mostrarLista()">
            <h5>Ver lista de entrega</h5>
            <img src="img/listIcon.png" alt="Icono de lista con un l&#225;piz." />
        </button>
    </div>

    <div id="lista" style="display: none;">
        <h1>Tu pedido</h1>
        <div id="productos">
        <?php
            if (isset($_SESSION['infoDivProductos'])) {
                $infoDivProductos = $_SESSION['infoDivProductos'];
                echo "$infoDivProductos";
            }
        ?>
        </div>
        <div id="textoObservaciones">
            <h4>Observaciones del pedido</h4>
            <textarea id="observaciones"></textarea>
        </div>
        <div id="precioTotal">
            <h5 id="total">Total</h5>
            <h5 id="precioActual">$ 0.00</h5>
        </div>
        <div class="botonAlimentos">
            <button id="botonOcultar" class="botonOcultar" onclick="ocultarLista()">
                <h5>Ver alimentos</h5>
            </button>
        </div>
    </div>
    <button id="botonPago" class="botonPago" onclick="obtenerPago()" >
        <div class="pago">
            <h5 class="pago">Continuar con método de pago</h5>
            <div class="imgPago">
                <img src="img\pagoIcon.png" alt="Icono de billetes">
            </div>
        </div>
    </button>
    
    <div class="tipoItem">
        <img class="item" src="img/burguerBg.png" alt="Imagen con una hamburguesa con papas">
        <div class="listarItem">
            <h5 class="tipoItem">Hamburguesas</h5>
            <button id="mostrarHamburguesas" class="mostrarHamburguesas" onclick="mostrarHamburguesa()">
                <h5>Mostrar u ocultar</h5>
            </button>
        </div>
    </div>

    <div class="listadoHamburguesa" id="lista1" style="display:none;">
    <?php    
    foreach ($_SESSION['fetchedInfo'] as $num) {    
        if ($num['id'] == 11) {
            echo "
            <div class='iterarItem'>
                <div class='tituloItem'>
                    <h4 id='Alim1valor{$num['id']}'>{$num['tipoHamburguesa']}</h4>
                    <h5 id='Alim1precio{$num['id']}'>$ {$num['precio']}</h5>
                </div>    
                <div class='descripcion'>
                    <p>{$num['ingredientes']}</p>
                </div>
                <div class='cantidad'>
                    <h4>Cantidad</h4>
                    <select  name='cantidad' id='cantidad{$num['id']}'>";
                        for ($i = 1; $i <= 10; $i++) {
                            echo "<option value='$i'>$i</option>";
                        }
                        echo "
                    </select>
                    <div class='enviarHamburguesa'>
                        <button onclick='enviarHamburguesa({$num['id']})'>
                            A&#241;adir
                        </button>
                        <h5 id='hamburguesa{$num['id']}' style='display:none;'>&excl;A&#241;adido!</h5>
                    </div>
                </div>
            </div>";
        } else {
            echo "
            <div class='iterarItem'>
                <div class='tituloItem'>
                    <h4 id='Alim1valor{$num['id']}'>HAMBURGUESA {$num['tipoHamburguesa']}</h4>
                    <h5 id='Alim1precio{$num['id']}'>$ {$num['precio']}</h5>
                </div>    
                <div class='descripcion'>
                    <p>{$num['ingredientes']}</p>
                </div>
                <div class='cantidad'>
                    <h4>Cantidad</h4>
                    <select  name='cantidad' id='cantidad{$num['id']}'>";
                        for ($i = 1; $i <= 10; $i++) {
                            echo "<option value='$i'>$i</option>";
                        }
                        echo "
                    </select>
                    <div class='enviarHamburguesa'>
                        <button onclick='enviarHamburguesa({$num['id']})'>
                            A&#241;adir
                        </button>
                        <h5 id='hamburguesa{$num['id']}' style='display:none;'>&excl;A&#241;adido!</h5>
                    </div>
                </div>
            </div>";
        }
    }
    ?>
    </div>


    <div class="tipoItem">
        <img class="item" src="img\bolo&#241;esaBg.png" alt="Imagen con un plato de bolo&#241;esa">
        <div class="listarItem">
            <h5 class="tipoItem">Pastas</h5>
            <button id="mostrarPastas" class="mostrarPastas" onclick="mostrarPasta()">
                <h5>Mostrar u ocultar</h5>
            </button>
        </div>
    </div>

    <div class="listadoPasta" id="lista2" style="display:none;">
    <?php
    for ($num = 0; $num < 2; $num++) {
        $elementoActual = $_SESSION['fetchedInfoPasta'][$num];
        echo "
        <div class='iterarItem'>
            <div class='tituloItem'>
                <h4 id='Alim2valor{$elementoActual['id']}'>{$elementoActual['tipoPasta']}</h4>
                <h5 id='Alim2precio{$elementoActual['id']}'>$ {$elementoActual['precio']}</h5>
            </div>    
            <div class='cantidad'>
                <h4 >Cantidad</h4>
                <select name='cantidad' id='cantidadAlim2{$elementoActual['id']}'>";
                    for ($i = 1; $i <= 10; $i++) {
                        echo "<option value='$i'>$i</option>";
                    }
                    echo "
                </select>
                <div class='enviarPasta'>
                    <button onclick='enviarPasta({$elementoActual['id']})'>
                        A&#241;adir
                    </button>
                    <h5 id='pasta{$elementoActual['id']}' style='display:none;'>&excl;A&#241;adido!</h5>
                </div>
            </div>
        </div>";
    }
    ?>
    <?php
    for ($num = 2; $num < 5; $num++) {
        $elementoActual = $_SESSION['fetchedInfoPasta'][$num];
        echo "
        <div class='iterarItem'>
            <div class='tituloItem'>
                <h4 id='Alim2valor{$elementoActual['id']}'>{$elementoActual['tipoPasta']}</h4>
                <h5 id='Alim2precio{$elementoActual['id']}'>$150.00</h5>
            </div>    
            <div class='descripcion'>
                <p>{$elementoActual['descripcion']}</p>
            </div>
            <div class='cantidad'>
                <h4>Cantidad</h4>
                <select name='cantidad' id='cantidadAlim2{$elementoActual['id']}'>";
                    for ($i = 1; $i <= 10; $i++) {
                        echo "<option value='$i'>$i</option>";
                    }
                    echo "
                </select>
                <select name='tipo' id='opcionAlim2{$elementoActual['id']}' onchange='actualizarPrecio({$elementoActual['id']})'>
                    <option value='150.00'>CON POLLO</option>
                    <option value='190.00'>CON ARRACHERA</option>
                </select>  
                <div class='enviarPasta' id='enviarPasta2'>
                    <button onclick='enviarPasta2({$elementoActual['id']})'>
                        A&#241;adir
                    </button>
                    <h5 id='pasta{$elementoActual['id']}' style='display:none;'>&excl;A&#241;adido!</h5>
                </div>
            </div>
        </div>";
    }
    ?>
    </div>

    <div class="tipoItem">
        <img class="item" src="img/paniniBg.png" alt="Imagen con una hamburguesa con papas">
        <div class="listarItem">
            <h5 class="tipoItem">Entradas y snacks</h5>
            <button id="mostrarEntradas" class="mostrarEntradas" onclick="mostrarEntrada()">
                <h5>Mostrar u ocultar</h5>
            </button>
        </div>
    </div>


    <div class="listadoEntrada" id="lista3" style="display:none;">
    <?php
    for ($num = 0; $num < 2; $num++) {
        $elementoActualAlim3 = $_SESSION['fetchedInfoEntrada'][$num];
        echo "
        <div class='iterarItem'>
            <div class='tituloItem'>
                <h4 id='Alim3valor{$elementoActualAlim3['id']}'>{$elementoActualAlim3['tipoEntrada']}</h4>
                <h5 id='Alim3precio{$elementoActualAlim3['id']}'>$125.00</h5>
            </div>    
            <div class='descripcion'>
                <p>{$elementoActualAlim3['descripcion']}</p>
            </div>
            <div class='cantidad'>
                <h4>Cantidad</h4>
                <select name='cantidad' id='cantidadAlim3{$elementoActualAlim3['id']}'>";
                    for ($i = 1; $i <= 10; $i++) {
                        echo "<option value='$i'>$i</option>";
                    }
                    echo "</select>";
                    if ($num == 0) {
                        echo "
                        <select name='tipo' class='Alim3LineH' id='opcionAlim3{$elementoActualAlim3['id']}' onchange='actualizarPrecioAlim3({$elementoActualAlim3['id']})'>
                            <option value='125.00'>POLLO A LA PLANCHA</option>
                            <option value='125.00'>QUESOS</option>
                            <option value='110.00'>VEGETARIANO</option>
                        </select> ";
                    } else if ($num == 1) {
                        echo "
                        <select name='tipo' class='Alim3LineH' id='opcionAlim3{$elementoActualAlim3['id']}' onchange='actualizarPrecioAlim3({$elementoActualAlim3['id']})'>
                            <option value='30.00'>CL&#193;SICO</option>
                            <option value='50.00'>CON PAPAS</option>
                            <option value='50.00'>CON QUESO</option>
                            <option value='50.00'>HAWAIANO</option>
                            <option value='65.00'>CHAMPI&#209;ON CON QUESO</option>
                            <option value='85.00'>ARRACHERA</option>
                        </select> ";
                    } 
                echo "
                <div class='enviarEntrada' id='enviarEntrada3'>
                    <button onclick='enviarEntrada3({$elementoActualAlim3['id']})'>
                        A&#241;adir
                    </button>
                    <h5 id='entrada{$elementoActualAlim3['id']}' style='display:none;'>&excl;A&#241;adido!</h5>
                </div>
            </div>
        </div>";
    }
    ?>
    <?php    
    for ($num = 2; $num < 5; $num++) {
        $elementoActualAlim3 = $_SESSION['fetchedInfoEntrada'][$num];   
            echo "
            <div class='iterarItem'>
                <div class='tituloItem'>
                    <h4 id='Alim3valor{$elementoActualAlim3['id']}'>{$elementoActualAlim3['tipoEntrada']}</h4>
                    <h5 id='Alim3precio{$elementoActualAlim3['id']}'>$ {$elementoActualAlim3['precio']}</h5>
                </div>    
                <div class='descripcion'>
                    <p>{$elementoActualAlim3['descripcion']}</p>
                </div>
                <div class='cantidad' id='mostrarTipo1'>
                    <h4>Cantidad</h4>
                    <select  name='cantidad' id='cantidadAlim3{$elementoActualAlim3['id']}'>";
                        for ($i = 1; $i <= 10; $i++) {
                            echo "<option value='$i'>$i</option>";
                        }
                        echo "
                    </select>
                    <div class='enviarEntrada'>
                        <button onclick='enviarEntrada3tipo1({$elementoActualAlim3['id']})'>
                            A&#241;adir
                        </button>
                        <h5 id='entrada{$elementoActualAlim3['id']}' style='display:none;'>&excl;A&#241;adido!</h5>
                    </div>
                </div>
            </div>";
    }
    ?>
    <?php
    for ($num = 5; $num < 7; $num++) {
        $elementoActual = $_SESSION['fetchedInfoEntrada'][$num];
        echo "
        <div class='iterarItem'>
            <div class='tituloItem'>
                <h4 id='Alim3valor{$elementoActual['id']}'>{$elementoActual['tipoEntrada']}</h4>
                <h5 id='Alim3precio{$elementoActual['id']}'>$ {$elementoActual['precio']}</h5>
            </div>    
            <div class='cantidad' id='tipo3'>
                <h4 >Cantidad</h4>
                <select name='cantidad' id='cantidadAlim3{$elementoActual['id']}'>";
                    for ($i = 1; $i <= 10; $i++) {
                        echo "<option value='$i'>$i</option>";
                    }
                    echo "
                </select>
                <div class='enviarEntradaTipo3'>
                    <button onclick='enviarEntrada3Tipo3({$elementoActual['id']})'>
                        A&#241;adir
                    </button>
                    <h5 id='entrada{$elementoActual['id']}' style='display:none;'>&excl;A&#241;adido!</h5>
                </div>
            </div>
        </div>";
    }
    ?>
    </div>

    <div class="tipoItem">
        <img class="item" src="img/bebidasBg.png" alt="Imagen con un tarro con te de gengibre y miel">
        <div class="listarItem">
            <h5 class="tipoItem">Bebidas</h5>
            <button id="mostrarBebidas" class="mostrarBebidas" onclick="mostrarBebida()">
                <h5>Mostrar u ocultar</h5>
            </button>
        </div>
    </div>


    <div class="listadoBebidas" id="lista4" style="display:none;">
    <?php
        $elementoActual = $_SESSION['fetchedInfoBebidas'][0];
        echo "
        <div class='iterarItem'>
            <div class='tituloItem'>
                <h4 id='Alim4valor{$elementoActual['id']}'>{$elementoActual['tipo']}</h4>
                <h5 id='Alim4precio{$elementoActual['id']}'>$60.00</h5>
            </div>    
            <div class='descripcion'>
                <p>{$elementoActual['descripcion']}</p>
            </div>
            <div class='cantidadAlim4Tipo1' id='tipo4sub1'>
                <h4>Cantidad</h4>
                <select name='cantidad' id='cantidadAlim4{$elementoActual['id']}'>";   //Bebida1 Tipo1 actualizarPrecioAlim4Tipo1 actualizarPrecioAlim4Tipo1Sub1 enviarBebida1//
                    for ($i = 1; $i <= 10; $i++) {
                        echo "<option value='$i'>$i</option>";
                    }
                    echo "
                </select>";
                    if ($_SESSION['entrega'] == 'local') {
                        echo "
                        <select name='tipo' class='selectVariado' id='opcionAlim4{$elementoActual['id']}' onchange='actualizarPrecioAlim4Tipo1({$elementoActual['id']})'>
                            <option value='60.00'>Vaso 500 ml.</option>
                            <option value='85.00'>1 Litro</option>
                            <option value='120.00'>JARRA 2 L.</option>
                        </select>";  
                    } else if ($_SESSION['entrega'] != 'local'){
                        echo "
                        <select name='tipo' class='selectVariado' id='opcionAlim4{$elementoActual['id']}' onchange='actualizarPrecioAlim4Tipo1({$elementoActual['id']})'>
                            <option value='60.00'>Vaso 500 ml.</option>
                            <option value='85.00'>1 Litro</option>
                        </select>";  
                    } 
                echo "
                <select name='tipo' class='selectVariado' id='opcionAlim4sub2{$elementoActual['id']}' >
                    <option value='1'>LIM&#211;N FRESA</option>
                    <option value='2'>LIM&#211;N KIWI</option>
                    <option value='3'>LIM&#211;N FRESH</option>
                    <option value='4'>MARACUYA</option>
                </select>
                <div class='enviarBebida' id='enviarBebidaTipo1'>
                    <button onclick='enviarBebida1({$elementoActual['id']})'>
                        A&#241;adir
                    </button>
                    <h5 id='bebida{$elementoActual['id']}' style='display:none;'>&excl;A&#241;adido!</h5>
                </div>
            </div>
        </div>";            //Bebida1 Tipo1 actualizarPrecioAlim4Tipo1 actualizarPrecioAlim4Tipo1Sub1 enviarBebida1//
    ?>
    <?php
        $elementoActual = $_SESSION['fetchedInfoBebidas'][1];
        echo "
        <div class='iterarItem'>
            <div class='tituloItem'>
                <h4 id='Alim4valor{$elementoActual['id']}'>{$elementoActual['tipo']}</h4>
                <h5 id='Alim4precio{$elementoActual['id']}'>$65.00</h5>
            </div>    
            <div class='descripcion'>
                <p>{$elementoActual['descripcion']}</p>
            </div>
            <div class='cantidadAlim4Tipo2' id='tipo4sub2'>
                <h4>Cantidad</h4>
                <select name='cantidad' id='cantidadAlim4{$elementoActual['id']}'>"; //Bebida2 Tipo2 actualizarPrecioAlim4Tipo2 enviarBebida2//
                    for ($i = 1; $i <= 10; $i++) {
                        echo "<option value='$i'>$i</option>";
                    }
                    echo "
                </select>";
                    if ($_SESSION['tipoEntrega'] == 'local') {
                        echo "
                        <select name='tipo' id='opcionAlim4{$elementoActual['id']}' onchange='actualizarPrecioAlim4Tipo2({$elementoActual['id']})'>
                            <option value='65.00'>Vaso 500 ml.</option>
                            <option value='90.00'>1 Litro</option>
                            <option value='120.00'>JARRA 2 L.</option>
                        </select>";  
                    } else {
                        echo "
                        <select name='tipo' id='opcionAlim4{$elementoActual['id']}' onchange='actualizarPrecioAlim4Tipo2({$elementoActual['id']})'>
                            <option value='65.00'>Vaso 500 ml.</option>
                            <option value='100.00'>1 Litro</option>
                        </select>";  
                    } 
                echo "
                <div class='enviarBebida' id='enviarBebida'>
                    <button onclick='enviarBebida2({$elementoActual['id']})'>
                        A&#241;adir
                    </button>
                    <h5 id='bebida{$elementoActual['id']}' style='display:none;'>&excl;A&#241;adido!</h5>
                </div>
            </div>
        </div>"; //Bebida2 Tipo2 actualizarPrecioAlim4Tipo2 enviarBebida2//
    ?>
    <?php
    for ($num = 2; $num < 4; $num++) {
        $elementoActualAlim4 = $_SESSION['fetchedInfoBebidas'][$num];
        echo "
        <div class='iterarItem'>
            <div class='tituloItem'>
                <h4 id='Alim4valor{$elementoActualAlim4['id']}'>{$elementoActualAlim4['tipo']}</h4>
                <h5 id='Alim4precio{$elementoActualAlim4['id']}'>$60.00</h5>
            </div>    
            <div class='descripcion'>
                <p>{$elementoActualAlim4['descripcion']}</p>
            </div>
            <div class='cantidadAlim4Tipo3' id='tipo4sub3'>
                <h4>Cantidad</h4>
                <select name='cantidad' id='cantidadAlim4{$elementoActualAlim4['id']}'>"; //Bebida34 Tipo3 actualizarPrecioAlim4Tipo3 enviarBebida3//
                    for ($i = 1; $i <= 10; $i++) {
                        echo "<option value='$i'>$i</option>";
                    }
                    echo "</select>";
                    if ($_SESSION['tipoEntrega'] == 'local') {
                        echo "
                        <select name='tipo' id='opcionAlim4{$elementoActualAlim4['id']}' onchange='actualizarPrecioAlim4Tipo3({$elementoActualAlim4['id']})'>
                            <option value='65.00'>Vaso 500 ml.</option>
                            <option value='100.00'>1 Litro</option>
                            <option value='130.00'>JARRA 2 L.</option>
                        </select>";  
                    } else {
                        echo "
                        <select name='tipo' id='opcionAlim4{$elementoActualAlim4['id']}' onchange='actualizarPrecioAlim4Tipo3({$elementoActualAlim4['id']})'>
                            <option value='65.00'>Vaso 500 ml.</option>
                            <option value='100.00'>1 Litro</option>
                        </select>";  
                    } 
                echo "
                <div class='enviarBebida' id='enviarBebida'>
                    <button onclick='enviarBebida3({$elementoActualAlim4['id']})'>
                        A&#241;adir
                    </button>
                    <h5 id='bebida{$elementoActualAlim4['id']}' style='display:none;'>&excl;A&#241;adido!</h5>
                </div>
            </div>
        </div>"; //Bebida34 Tipo3 actualizarPrecioAlim4Tipo3 enviarBebida3//
    }
    ?>
    <?php
        $elementoActual = $_SESSION['fetchedInfoBebidas'][4];
        echo "
        <div class='iterarItem'>
            <div class='tituloItem'>
                <h4 id='Alim4valor{$elementoActual['id']}'>{$elementoActual['tipo']}</h4>
                <h5 id='Alim4precio{$elementoActual['id']}'>$25.00</h5>
            </div>    
            <div class='cantidadAlim4Tipo4' id='tipo4sub4'>
                <h4>Cantidad</h4>
                <select name='cantidad' id='cantidadAlim4{$elementoActual['id']}'>"; //Bebida5 Tipo4 actualizarPrecioTipo4 enviarBebida4//
                    for ($i = 1; $i <= 10; $i++) {
                        echo "<option value='$i'>$i</option>";
                    }
                    echo "
                </select>
                <select name='tipo' id='opcionAlim4{$elementoActual['id']}' onchange='actualizarPrecioAlim4Tipo4({$elementoActual['id']})'>
                    <option value='25.00'>AGUA</option>
                    <option value='25.00'>COCA COLA</option>
                    <option value='25.00'>COCA COLA SIN AZUCAR</option>
                    <option value='25.00'>AGUA MINERAL</option>
                </select>  
                <div class='enviarBebida' id='enviarBebida'>
                    <button onclick='enviarBebida4({$elementoActual['id']})'>
                        A&#241;adir
                    </button>
                    <h5 id='bebida{$elementoActual['id']}' style='display:none;'>&excl;A&#241;adido!</h5>
                </div>
            </div>
        </div>"; //Bebida5 Tipo4 actualizarPrecioTipo4 enviarBebida4//
    ?>
    <?php
        $elementoActual = $_SESSION['fetchedInfoBebidas'][5];
        echo "
        <div class='iterarItem'>
            <div class='tituloItem'>
                <h4 id='Alim4valor{$elementoActual['id']}'>{$elementoActual['tipo']}</h4>
                <h5 id='Alim4precio{$elementoActual['id']}'>$65.00</h5>
            </div>    
            <div class='descripcion'>
                <p>{$elementoActual['descripcion']}</p>
            </div>
            <div class='cantidadAlim4Tipo5' id='tipo4sub5'>
                <h4>Cantidad</h4>
                <select name='cantidad' id='cantidadAlim4{$elementoActual['id']}'>"; //Bebida6 Tipo5 actualizarPrecioTipo5 enviarBebida5//
                    for ($i = 1; $i <= 10; $i++) {
                        echo "<option value='$i'>$i</option>";
                    }
                    echo "
                </select>
                <select name='tipo' id='opcionAlim4{$elementoActual['id']}'>
                    <option value='1'>DURAZNO</option>
                    <option value='2'>PIÑA</option>
                    <option value='3'>FRESA</option>
                    <option value='4'>TAMARINDO</option>
                </select>  
                <div class='enviarBebida' id='enviarBebida'>
                    <button onclick='enviarBebida5({$elementoActual['id']})'>
                        A&#241;adir
                    </button>
                    <h5 id='bebida{$elementoActual['id']}' style='display:none;'>&excl;A&#241;adido!</h5>
                </div>
            </div>
        </div>"; //Bebida6 Tipo5 actualizarPrecioTipo5 enviarBebida5//
    ?>
   <?php
        $elementoActual = $_SESSION['fetchedInfoBebidas'][6];
        echo "
        <div class='iterarItem'>
            <div class='tituloItem'>
                <h4 id='Alim4valor{$elementoActual['id']}'>{$elementoActual['tipo']}</h4>
                <h5 id='Alim4precio{$elementoActual['id']}'>$65.00</h5>
            </div>    
            <div class='descripcion'>
                <p>{$elementoActual['descripcion']}</p>
            </div>
            <div class='cantidadAlim4Tipo6' id='tipo4sub6'>
                <h4>Cantidad</h4>
                <select name='cantidad' id='cantidadAlim4{$elementoActual['id']}'>"; //Bebida7 Tipo6  enviarBebida6//
                    for ($i = 1; $i <= 10; $i++) {
                        echo "<option value='$i'>$i</option>";
                    }
                    echo "
                </select>
                <div class='enviarBebida' id='enviarBebida'>
                    <button onclick='enviarBebida6({$elementoActual['id']})'>
                        A&#241;adir
                    </button>
                    <h5 id='bebida{$elementoActual['id']}' style='display:none;'>&excl;A&#241;adido!</h5>
                </div>
            </div>
        </div>"; //Bebida7 Tipo6  enviarBebida6//
    ?>
    <?php
    for ($num = 7; $num < 9; $num++) {
        $elementoActualAlim4 = $_SESSION['fetchedInfoBebidas'][$num];
        echo "
        <div class='iterarItem'>
            <div class='tituloItem'>
                <h4 id='Alim4valor{$elementoActualAlim4['id']}'>{$elementoActualAlim4['tipo']}</h4>
                <h5 id='Alim4precio{$elementoActualAlim4['id']}'>$ {$elementoActualAlim4['precio']}</h5>
            </div>    
            <div class='descripcion'>
                <p>{$elementoActualAlim4['descripcion']}</p>
            </div>
            <div class='cantidadAlim4Tipo3' id='tipo4sub3'>
                <h4>Cantidad</h4>
                <select name='cantidad' id='cantidadAlim4{$elementoActualAlim4['id']}'>"; //Bebida89 Tipo7 actualizarPrecioAlim4Tipo7 enviarBebida7//
                    for ($i = 1; $i <= 10; $i++) {
                        echo "<option value='$i'>$i</option>";
                    }
                    echo "</select>";
                    if ($elementoActualAlim4['id'] == 8) {
                        echo "
                        <select name='tipo' id='opcionAlim4{$elementoActualAlim4['id']}'>
                            <option value='75.00'>DIABLITO</option>
                            <option value='75.00'>VAMPIRO</option>
                        </select>";  
                    } elseif ($elementoActualAlim4['id'] == 9) {
                        echo "
                        <select name='tipo' id='opcionAlim4{$elementoActualAlim4['id']}' >
                        <option value='80.00'>CHOCOPLATANO</option>
                        <option value='80.00'>FRESA CON QUESO DE BOLA</option>
                        <option value='80.00'>QUESO DE BOLA</option>
                        <option value='80.00'>GLORIA</option>
                        <option value='80.00'>ROMPOPE</option>
                        </select>";  
                    } 
                echo "
                <div class='enviarBebida' id='enviarBebida'>
                    <button onclick='enviarBebida7({$elementoActualAlim4['id']})'>
                        A&#241;adir
                    </button>
                    <h5 id='bebida{$elementoActualAlim4['id']}' style='display:none;'>&excl;A&#241;adido!</h5>
                </div>
            </div>
        </div>"; //Bebida89 Tipo3 actualizarPrecioAlim4Tipo3 enviarBebida3//
    }
    ?>
    <?php
        for ($num = 0; $num < 8; $num++) {
            $elementoActualAlim4 = $_SESSION['fetchedInfoBebidasPlus'][$num];   //Bebidas plus
         //Bebida5 Tipo5  enviarBebida5//
        echo "
        <div class='iterarItem'>  
            <div class='tituloItem'>
                <h4 id='Alim4valorPlus{$elementoActualAlim4['id']}'>BEBIDA CALIENTE TIPO {$elementoActualAlim4['tipo']}</h4>
                <h5 id='Alim4precioPlus{$elementoActualAlim4['id']}'>$ {$elementoActualAlim4['precio']}</h5>
            </div>    
            <div class='cantidad' id='tipo4sub7'>
                <h4>Cantidad</h4>
                <select name='cantidad' id='cantidadAlim4Plus{$elementoActualAlim4['id']}'>";
                    for ($i = 1; $i <= 10; $i++) {
                        echo "<option value='$i'>$i</option>";
                    }
                    echo "</select>";
                echo "
                <div class='enviarBebida' id='enviarBebida'>
                    <button onclick='enviarBebida8({$elementoActualAlim4['id']})'>
                        A&#241;adir
                    </button>
                    <h5 id='bebidaPlus{$elementoActualAlim4['id']}' style='display:none;'>&excl;A&#241;adido!</h5>
                </div>
            </div>
        </div>";
    }
    ?>
    <?php
        $elementoActual = $_SESSION['fetchedInfoBebidasPlus'][8];   //Bebidas plus te
        echo "
        <div class='iterarItem'>
            <div class='tituloItem'>
                <h4 id='Alim4valorPlus{$elementoActual['id']}'>{$elementoActual['tipo']}</h4>
                <h5 id='Alim4precioPlus{$elementoActual['id']}'>$50.00</h5>
            </div>   
            <div class='cantidadAlim4Tipo6' id='tipo4sub8'>
                <h4>Cantidad</h4>
                <select name='cantidad' id='cantidadAlim4Plus{$elementoActual['id']}'>"; //Bebida7 Tipo6  enviarBebida6//
                    for ($i = 1; $i <= 10; $i++) {
                        echo "<option value='$i'>$i</option>";
                    }
                    echo "
                </select>
                <select name='tipo' id='opcionAlim4Plus{$elementoActual['id']}'>
                    <option value='1'>VERDE TROPICAL</option>
                    <option value='2'>ARANDANOS</option>
                    <option value='3'>CITRICOS</option>
                    <option value='4'>MANZANILLA</option>
                    <option value='5'>JENGIBRE</option>
                    <option value='6'>FRUTOS ROJOS</option>
                    <option value='7'>CANELA</option>
                </select>  
                <div class='enviarBebida' id='enviarBebida'>
                    <button onclick='enviarBebida9({$elementoActual['id']})'>
                        A&#241;adir
                    </button>
                    <h5 id='bebidaPlus{$elementoActual['id']}' style='display:none;'>&excl;A&#241;adido!</h5>
                </div>
            </div>
        </div>";
    ?>
    <?php
    for ($num = 9; $num < 32; $num++) {
        $elementoActualAlim4 = $_SESSION['fetchedInfoBebidasPlus'][$num];   //Bebidas plus te
        echo "
        <div class='iterarItem'>
            <div class='tituloItem'>
                <h4 id='Alim4valorPlus{$elementoActualAlim4['id']}'>FRAPPE {$elementoActualAlim4['tipo']}</h4>
                <h5 id='Alim4precioPlus{$elementoActualAlim4['id']}'>$ {$elementoActualAlim4['precio']}</h5>
            </div>   
            <div class='cantidadAlim4Tipo6' id='tipo4sub7'>
                <h4 id='etiquetaCant'>Cantidad</h4>
                <select name='cantidad' id='cantidadAlim4Plus{$elementoActualAlim4['id']}'>"; //Bebida7 Tipo6  enviarBebida6//
                    for ($i = 1; $i <= 10; $i++) {
                        echo "<option value='$i'>$i</option>";
                    }
                    echo "
                </select>
                <div class='enviarBebida' id='enviarBebida'>
                    <button onclick='enviarBebida10({$elementoActualAlim4['id']})'>
                        A&#241;adir
                    </button>
                    <h5 id='bebidaPlus{$elementoActualAlim4['id']}' style='display:none;'>&excl;A&#241;adido!</h5>
                </div>
            </div>
        </div>";
        }
    ?>
    </div>

    <?php
        date_default_timezone_set('America/Mexico_City');
        if (date('H') > 8 AND date('H') < 12) {
            echo "
            <div class='tipoItem'>
                <img class='item' src='img/desayunosBg.png' alt='Imagen con un tarro con te de gengibre y miel'>
                <div class='listarItem'>
                    <h5 class='tipoItem'>Desayunos</h5>
                    <button id='mostrarDesayunos' class='mostrarDesayunos' onclick='mostrarDesayuno()'>
                        <h5>Mostrar u ocultar</h5>
                    </button>
                </div>
            </div>  
            <div class='listadoDesayuno' id='lista5' style='display:none;'>
            ";
            for ($num = 0; $num < 9; $num++) {
                $elementoActualAlim5 = $_SESSION['fetchedInfoDesayunos'][$num];   //Desayunos
                echo "
                    <div class='iterarItem'>
                        <div class='tituloItem'>
                            <h4 id='Alim5valor{$elementoActualAlim5['id']}'>{$elementoActualAlim5['tipoDesayuno']}</h4>
                            <h5 id='Alim5precio{$elementoActualAlim5['id']}'>$ {$elementoActualAlim5['precio']}</h5>
                        </div>   
                        <div class='descripcion'>
                            <p>{$elementoActualAlim5['descripcion']}</p>
                        </div>
                        <div class='cantidadAlim5Tipo1' id='tipo5sub1'>
                            <h4 id='etiquetaCant'>Cantidad</h4>
                            <select name='cantidad' id='cantidadAlim5{$elementoActualAlim5['id']}'>"; //Desayuno5 Tipo1  enviarDesayuno1//
                                for ($i = 1; $i <= 10; $i++) {
                                    echo "<option value='$i'>$i</option>";
                                }
                                echo "
                            </select>
                            <div class='enviarDesayuno' id='enviarDesayuno'>
                                <button onclick='enviarDesayuno1({$elementoActualAlim5['id']})'>
                                    A&#241;adir
                                </button>
                                <h5 id='desayunos{$elementoActualAlim5['id']}' style='display:none;'>&excl;A&#241;adido!</h5>
                            </div>
                        </div>
                    </div>
                ";
            }
            for ($num = 9; $num < 13; $num++) {
                $elementoActualAlim5 = $_SESSION['fetchedInfoDesayunos'][$num];   //Desayunos
                echo "
                    <div class='iterarItem'>
                        <div class='tituloItem'>
                            <h4 id='Alim5valor{$elementoActualAlim5['id']}'>{$elementoActualAlim5['tipoDesayuno']}</h4>
                            <h5 id='Alim5precio{$elementoActualAlim5['id']}'>$ {$elementoActualAlim5['precio']}</h5>
                        </div>   
                        <div class='cantidadAlim5Tipo1' id='tipo5sub1'>
                            <h4 id='etiquetaCant'>Cantidad</h4>
                            <select name='cantidad' id='cantidadAlim5{$elementoActualAlim5['id']}'>"; //Desayuno5 Tipo1  enviarDesayuno1//
                                for ($i = 1; $i <= 10; $i++) {
                                    echo "<option value='$i'>$i</option>";
                                }
                                echo "
                            </select>
                            <div class='enviarDesayuno' id='enviarDesayuno'>
                                <button onclick='enviarDesayuno1({$elementoActualAlim5['id']})'>
                                    A&#241;adir
                                </button>
                                <h5 id='desayunos{$elementoActualAlim5['id']}' style='display:none;'>&excl;A&#241;adido!</h5>
                            </div>
                        </div>
                    </div>
                ";
            }
            for ($num = 13; $num < 18; $num++) {
                $elementoActualAlim5 = $_SESSION['fetchedInfoDesayunos'][$num];   //Desayunos
                echo "
                    <div class='iterarItem'>
                        <div class='tituloItem'>
                            <h4 id='Alim5valor{$elementoActualAlim5['id']}'>{$elementoActualAlim5['tipoDesayuno']}</h4>
                            <h5 id='Alim5precio{$elementoActualAlim5['id']}'>$ {$elementoActualAlim5['precio']}</h5>
                        </div>";
                        if ($num == 13) {
                            echo "
                        <div class='descripcion'>
                            <p>{$elementoActualAlim5['descripcion']}</p>
                        </div>";
                        } else if ($num == 15) {
                            echo "
                        <div class='descripcion'>
                            <p>{$elementoActualAlim5['descripcion']}</p>
                        </div>";
                        } else if ($num == 16) {
                            echo "
                        <div class='descripcion'>
                            <p>{$elementoActualAlim5['descripcion']}</p>
                        </div>";
                        } else if ($num == 17) {
                            echo "
                        <div class='descripcion'>
                            <p>{$elementoActualAlim5['descripcion']}</p>
                        </div>";
                        } 
                        echo "
                        <div class='cantidadAlim5Tipo1' id='tipo5sub2'>
                            <h4 id='etiquetaCant'>Cantidad</h4>
                            <select name='cantidad' id='cantidadAlim5{$elementoActualAlim5['id']}'>"; //Desayuno5 Tipo1  enviarDesayuno1//
                                for ($i = 1; $i <= 10; $i++) {
                                    echo "<option value='$i'>$i</option>";
                                }
                                echo "</select>";
                                if ($num == 13) {
                                    echo "
                                    <select name='tipo' class='Alim5LineH' id='opcionAlim5{$elementoActualAlim5['id']}' onchange='actualizarPrecioAlim5({$elementoActualAlim5['id']})'>
                                        <option value='80.00'>LECHERA</option>
                                        <option value='80.00'>NUTELLA</option>
                                        <option value='80.00'>CAJETA</option>
                                        <option value='80.00'>MIEL</option>
                                    </select> ";
                                } else if ($num == 14) {
                                    echo "
                                    <select name='tipo' class='Alim5LineH' id='opcionAlim5{$elementoActualAlim5['id']}' onchange='actualizarPrecioAlim5({$elementoActualAlim5['id']})'>
                                        <option value='65.00'>CHOCOMILK</option>
                                        <option value='65.00'>PLATANO</option>
                                        <option value='65.00'>VAINILLA</option>
                                        <option value='65.00'>AVENA</option>
                                        <option value='65.00'>GRANOLA</option>
                                        <option value='65.00'>FRESA</option>
                                    </select> "; 
                                } else if ($num == 15) {
                                    echo "
                                    <select name='tipo' class='Alim5LineH' id='opcionAlim5{$elementoActualAlim5['id']}' onchange='actualizarPrecioAlim5({$elementoActualAlim5['id']})'>
                                        <option value='90.00'>CON POLLO</option>
                                        <option value='90.00'>CON HUEVO</option>
                                        <option value='150.00'>CON ARRACHERA</option>
                                    </select> ";
                                } else if ($num == 16) {
                                    echo "
                                    <select name='tipo' class='Alim5LineH' id='opcionAlim5{$elementoActualAlim5['id']}' onchange='actualizarPrecioAlim5({$elementoActualAlim5['id']})'>
                                        <option value='85.00'>A LA MEXICANA</option>
                                        <option value='85.00'>CON JAMON</option>
                                        <option value='85.00'>CON LONGANIZA</option>
                                        <option value='85.00'>CON SALCHICHA</option>
                                        <option value='85.00'>RANCHEROS</option>
                                        <option value='85.00'>ESTRELLADOS</option>
                                    </select> ";
                                } else if ($num == 17) {
                                    echo "
                                    <select name='tipo' class='Alim5LineH' id='opcionAlim5{$elementoActualAlim5['id']}' onchange='actualizarPrecioAlim5({$elementoActualAlim5['id']})'>
                                        <option value='100.00'>ESPINACAS</option>
                                        <option value='100.00'>CHAMPIÑONES</option>
                                        <option value='100.00'>JAMON</option>
                                        <option value='100.00'>CHISTORRA</option>
                                        <option value='100.00'>VEGETALES</option>
                                    </select> ";
                                } 
                            echo "
                            <div class='enviarDesayuno' id='enviarDesayuno'>
                                <button onclick='enviarDesayuno2({$elementoActualAlim5['id']})'>
                                    A&#241;adir
                                </button>
                                <h5 id='desayunos{$elementoActualAlim5['id']}' style='display:none;'>&excl;A&#241;adido!</h5>
                            </div>
                        </div>
                    </div>
                ";
            }
            echo "
            </div>
            ";
        }
    ?>
    <div class="espacio">

    </div>
    <form id="formularioEnvio" action="redirec.php" method="post">
        <input type="hidden" id="info" name="info">
        <input type="hidden" id="precio" name="precio">
        <input type="hidden" id="infoDivProductos" name="infoDivProductos">
        <input type="hidden" id="setObservaciones" name="setObservaciones">
        <input type="hidden" id="isButton" name="isButton">
    </form>
    </body>
</html>