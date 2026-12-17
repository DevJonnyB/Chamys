<?php
    ini_set('session.gc_maxlifetime', 21600);
    session_start();
    
    if (!isset($_SESSION['logged'])) {
        echo "<script>
                var confirmMessage = 'No se ha iniciado sesión, por favor registrate';
                var userConfirmed = confirm(confirmMessage);
                if (userConfirmed) {
                    window.location.href = 'index.php';
                } else {
                    window.location.href = 'index.php';
                }
            </script>";
    }

    mb_internal_encoding('UTF-8');
    header('Content-Type: text/html; charset=utf-8');
    include 'scripts/getAll.php';
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todas las ordenes</title>
    <link rel="stylesheet" href="styles/main.css">
    <script src="scripts\funciones.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
</head>
<body>
    <div class="header">
        <div class="iconContainer">
            <a href="https://chamyburguereats.webcindario.com/admin/home.php">
                <img src="../img/arrowBack.svg" alt="">
            </a>
        </div>
        <div class="tittle">
            <h5>
                Ordenes en total: 
                <?php $num_rows = $_SESSION['num_rows']; echo "$num_rows"; ?>
            </h5>
        </div>
    </div>
    <div class="content">
        <div class="mainTitle">
            <div class="selection">
                <h5>Ordenar por</h5>
                <select name="orden" id="orden">
                    <option value="0">Fecha</option>
                    <option value="1">Tipo de entrega</option>
                    <option value="2">Tipo de pago</option>
                </select>
            </div>
            <div class="table">
                <table>
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Tipo de pago</th>
                            <th>Estado</th>
                            <th>Tipo de entrega</th>
                        </tr>
                    </thead>
                </table>
            </div>
            <?php
            foreach ($_SESSION['fetch_fecha'] as $ordenes) {
                echo "<div class='orden0'>
                <div class='subTittle'>
                <button class='botonMostrar' id='mostrar{$ordenes['id']}' 
                onclick='mostrar({$ordenes['id']})' 
                style='display: flex; 
                flex-direction: column-reverse;
                background-color: transparent;
                border: none; width: 100%; height: auto; 
                justify-content: center;
                align-items: center'>
                <table class='tableElements'>
                <tbody>
                    <tr class='tableRow'>
                    <td><div>{$ordenes['fecha']}</div></td>
                    <td><div>";
                    if ($ordenes['tipo_pago'] == '0'){
                        echo "Efectivo";
                    } else if ($ordenes['tipo_pago'] == '1'){
                        echo "Transferencia";
                    } else if ($ordenes['tipo_pago'] == '2'){
                        echo "Tarjeta";
                    } else {
                        echo "{$ordenes['tipo_pago']}";
                    }
                    echo "
                    </div></td>
                    <td><div id='estado0{$ordenes['id']}'>";
                    if ($ordenes['estado'] == '0'){
                        echo "Sin atender";
                    } else if ($ordenes['estado'] == '1'){
                        echo "Revisada";
                    } else if ($ordenes['estado'] == '2'){
                        echo "Rechazada";
                    } else if ($ordenes['estado'] == '3'){
                        echo "Atendida (domicilio)";
                    } else if ($ordenes['estado'] == '4'){
                        echo "Atendida (en restaurant)";
                    } else if ($ordenes['estado'] == '5'){
                        echo "Cancelada";
                    } else {
                        echo "{$ordenes['estado']}";
                    }
                    echo "
                    </div></td>
                    <td><div>";
                    if ($ordenes['tipo_entrega'] == '0'){
                        echo "Comer en local";
                    } else if ($ordenes['tipo_entrega'] == '1'){
                        echo "Llevar a domicilio";
                    } else if ($ordenes['tipo_entrega'] == '2'){
                        echo "Recoger en local";
                    } else {
                        echo "{$ordenes['tipo_entrega']}";
                    }
                    echo "
                    </div></td>
                    <div class='subMenu' id='oculto{$ordenes['id']}' style='display: none;'>
                        <div class='mainV'>
                            <div class='midH'>
                                <div class='subH'>
                                    <h6>Tipo de pago</h6>
                                    <h6 class='round'>
                                    ";
                                    if ($ordenes['tipo_pago'] == '0'){
                                        echo "Efectivo";
                                    } else if ($ordenes['tipo_pago'] == '1'){
                                        echo "Transferencia";
                                    } else if ($ordenes['tipo_pago'] == '2'){
                                        echo "Tarjeta";
                                    } else {
                                        echo "{$ordenes['tipo_pago']}";
                                    }
                                    echo "
                                    </h6>
                                </div>
                                <div class='subH'>
                                    <h6>Entregar a:</h6>
                                    <h6 class='round'>{$ordenes['responsable']}</h6>
                                </div>
                            </div>
                            <div class='midH'>
                                <div class='subH'>
                                    ";
                                    if ($ordenes['tipo_entrega'] == '0'){
                                        echo "
                                        <h6>No. de mesa</h6>
                                        <h6 class='round'>
                                            {$ordenes['no_mesa']}
                                        </h6>";
                                    } else if ($ordenes['tipo_entrega'] == '1'){
                                        echo "
                                        <h6>Dirección</h6>
                                        <h6 class='round'>
                                        {$ordenes['direccion']}
                                        </h6>
                                        ";
                                    }
                                echo "
                                </div>
                                <div class='subH'>
                                    <h6>Cambiar estado</h6>
                                    <select id='estadosel{$ordenes['id']}'>
                                        <option value='0'>Sin atender</option>
                                        <option value='1'>Atender</option>
                                        <option value='2'>Rechazar</option>
                                        <option value='3'>Completada (a domicilio)</option>
                                        <option value='4'>Completada (en restaurant)</option>
                                    </select>
                                </div>
                            </div>
                            <div class='midH'>
                                <div class='subH'>
                                    <h6>Total</h6>
                                    <h6 class='round'>
                                    {$ordenes['precio_total']}
                                    </h6>
                                </div>";
                                if ($ordenes['tipo_pago'] == '1'){
                                echo "
                                <div class='subH'>
                                    <h6>Imagen adjunta</h6>
                                    <div style='width: 20vw; height: 40vh;' >

                                    <img class='medImg' src='../imgPlus/{$ordenes['nombre_imagen']}'>
                                    </div>
                                </div>";
                                }
                                echo "
                            </div>
                            <div class='midH'>
                                <div class='innerV'>
                                    <h6>Observaciones</h6>
                                    <div class='roundContainer'>   
                                        <div class='flat'>
                                        {$ordenes['observaciones']}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class='lastH'>
                                <div class='roundContainer'>    
                                    <div class='tableV'>
                                        <div class='tableTittle'>
                                            <h5 class='elementTittle'>Alimentos</h5>
                                        </div>
                                        <div class='elementoDiv'>
                                        "; 
                                            $alimentos = $ordenes['alimentos'];
                                            $array = json_decode($alimentos, false, 512, JSON_UNESCAPED_UNICODE);
                                            // Recorre el array
                                            foreach($array as $key => $elemento){
                                                // Reemplaza los caracteres Unicode no decodificados
                                                $array[$key] = str_replace('u00d3', 'Ó', $elemento);
                                                echo "<h5>{$array[$key]}</h5>";
                                            }
                                        echo "
                                        </div>
                                    </div>
                                    <div class='tableV'>
                                        <div class='tableTittle'>
                                            <h5 class='elementTittle'>Cantidades</h5>
                                        </div>
                                        <div class='elementoDiv'>
                                        "; 
                                            $alimentos = $ordenes['cantidades'];
                                            $array = json_decode($alimentos, false, 512, JSON_UNESCAPED_UNICODE);
                                            // Recorre el array
                                            foreach($array as $key => $elemento){
                                                // Reemplaza los caracteres Unicode no decodificados
                                                $array[$key] = str_replace('u00d3', 'Ó', $elemento);
                                                echo "<h5>{$array[$key]}</h5>";
                                            }
                                        echo "
                                        </div>
                                    </div>
                                    <div class='tableV'>
                                        <div class='tableTittle'>
                                            <h5 class='elementTittle'>Precios</h5>
                                        </div>
                                        <div class='elementoDiv'>
                                        "; 
                                            $alimentos = $ordenes['precios'];
                                            $array = json_decode($alimentos, false, 512, JSON_UNESCAPED_UNICODE);
                                            // Recorre el array
                                            foreach($array as $key => $elemento){
                                                // Reemplaza los caracteres Unicode no decodificados
                                                $array[$key] = str_replace('u00d3', 'Ó', $elemento);
                                                echo "<h5>{$array[$key]}</h5>";
                                            }
                                        echo "
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class='finalH'>
                            <button class='guardar' id='guardar{$ordenes['id']}' 
                                onclick='guardarOrden({$ordenes['id']})'>
                                Guardar
                            </button>
                        </div>
                        </div>
                        ";
                        echo "
                    </div>
                    </tr>
                </tbody>
                </table>
                </button>
                </div>
            </div>";
            }
            ?>
            <?php
            foreach ($_SESSION['fetch_entrega'] as $ordenes) {
            echo "<div class='orden1'>
                <div class='subTittle'>
                <button class='botonMostrar' id='mostrar{$ordenes['id']}' 
                onclick='mostrar_dupl({$ordenes['id']})' 
                style='display: flex; 
                flex-direction: column-reverse;
                background-color: transparent;
                border: none; width: 100%; height: auto; 
                justify-content: center;
                align-items: center'>
                <table class='tableElements'>
                <tbody>
                    <tr class='tableRow'> 
                    <td><div>{$ordenes['fecha']}</div></td>
                    <td><div>";
                    if ($ordenes['tipo_pago'] == '0'){
                        echo "Efectivo";
                    } else if ($ordenes['tipo_pago'] == '1'){
                        echo "Transferencia";
                    } else if ($ordenes['tipo_pago'] == '2'){
                        echo "Tarjeta";
                    } else {
                        echo "{$ordenes['tipo_pago']}";
                    }
                    echo "
                    </div></td>
                    <td><div id='estado1{$ordenes['id']}'>";
                    if ($ordenes['estado'] == '0'){
                        echo "Sin atender";
                    } else if ($ordenes['estado'] == '1'){
                        echo "Revisada";
                    } else if ($ordenes['estado'] == '2'){
                        echo "Rechazada";
                    } else if ($ordenes['estado'] == '3'){
                        echo "Atendida (domicilio)";
                    } else if ($ordenes['estado'] == '4'){
                        echo "Atendida (en restaurant)";
                    } else if ($ordenes['estado'] == '5'){
                        echo "Cancelada";
                    } else {
                        echo "{$ordenes['estado']}";
                    }
                    echo "
                    </div></td>
                    <td><div>";
                    if ($ordenes['tipo_entrega'] == '0'){
                        echo "Comer en local";
                    } else if ($ordenes['tipo_entrega'] == '1'){
                        echo "Llevar a domicilio";
                    } else if ($ordenes['tipo_entrega'] == '2'){
                        echo "Recoger en local";
                    } else {
                        echo "{$ordenes['tipo_entrega']}";
                    }
                    echo "
                    </div></td>
                    <div class='subMenu' id='oculto_dupl{$ordenes['id']}' style='display: none;'>
                        <div class='mainV'>
                            <div class='midH'>
                                <div class='subH'>
                                    <h6>Tipo de pago</h6>
                                    <h6 class='round'>
                                    ";
                                    if ($ordenes['tipo_pago'] == '0'){
                                        echo "Efectivo";
                                    } else if ($ordenes['tipo_pago'] == '1'){
                                        echo "Transferencia";
                                    } else if ($ordenes['tipo_pago'] == '2'){
                                        echo "Tarjeta";
                                    } else {
                                        echo "{$ordenes['tipo_pago']}";
                                    }
                                    echo "
                                    </h6>
                                </div>
                                <div class='subH'>
                                    <h6>Entregar a:</h6>
                                    <h6 class='round'>{$ordenes['responsable']}</h6>
                                </div>
                            </div>
                            <div class='midH'>
                                <div class='subH'>
                                    ";
                                    if ($ordenes['tipo_entrega'] == '0'){
                                        echo "
                                        <h6>No. de mesa</h6>
                                        <h6 class='round'>
                                            {$ordenes['no_mesa']}
                                        </h6>";
                                    } else if ($ordenes['tipo_entrega'] == '1'){
                                        echo "
                                        <h6>Dirección</h6>
                                        <h6 class='round'>
                                        {$ordenes['direccion']}
                                        </h6>
                                        ";
                                    }
                                echo "
                                </div>
                                <div class='subH'>
                                    <h6>Cambiar estado</h6>
                                    <select id='estadodupl{$ordenes['id']}'>
                                        <option value='0'>Sin atender</option>
                                        <option value='1'>Atender</option>
                                        <option value='2'>Rechazar</option>
                                        <option value='3'>Completada (a domicilio)</option>
                                        <option value='4'>Completada (en restaurant)</option>
                                    </select>
                                </div>
                            </div>
                            <div class='midH'>
                                <div class='subH'>
                                    <h6>Total</h6>
                                    <h6 class='round'>
                                    {$ordenes['precio_total']}
                                    </h6>
                                </div>";
                                if ($ordenes['tipo_pago'] == '1'){
                                echo "
                                <div class='subH'>
                                    <h6>Imagen adjunta</h6>
                                    <div style='width: 20vw; height: 40vh;' >

                                    <img class='medImg' src='../imgPlus/{$ordenes['nombre_imagen']}'>
                                    </div>
                                </div>";
                                }
                                echo "
                            </div>
                            <div class='midH'>
                                <div class='innerV'>
                                    <h6>Observaciones</h6>
                                    <div class='roundContainer'>   
                                        <div class='flat'>
                                        {$ordenes['observaciones']}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class='lastH'>
                                <div class='roundContainer'>    
                                    <div class='tableV'>
                                        <div class='tableTittle'>
                                            <h5 class='elementTittle'>Alimentos</h5>
                                        </div>
                                        <div class='elementoDiv'>
                                        "; 
                                            $alimentos = $ordenes['alimentos'];
                                            $array = json_decode($alimentos, false, 512, JSON_UNESCAPED_UNICODE);
                                            // Recorre el array
                                            foreach($array as $key => $elemento){
                                                // Reemplaza los caracteres Unicode no decodificados
                                                $array[$key] = str_replace('u00d3', 'Ó', $elemento);
                                                echo "<h5>{$array[$key]}</h5>";
                                            }
                                        echo "
                                        </div>
                                    </div>
                                    <div class='tableV'>
                                        <div class='tableTittle'>
                                            <h5 class='elementTittle'>Cantidades</h5>
                                        </div>
                                        <div class='elementoDiv'>
                                        "; 
                                            $alimentos = $ordenes['cantidades'];
                                            $array = json_decode($alimentos, false, 512, JSON_UNESCAPED_UNICODE);
                                            // Recorre el array
                                            foreach($array as $key => $elemento){
                                                // Reemplaza los caracteres Unicode no decodificados
                                                $array[$key] = str_replace('u00d3', 'Ó', $elemento);
                                                echo "<h5>{$array[$key]}</h5>";
                                            }
                                        echo "
                                        </div>
                                    </div>
                                    <div class='tableV'>
                                        <div class='tableTittle'>
                                            <h5 class='elementTittle'>Precios</h5>
                                        </div>
                                        <div class='elementoDiv'>
                                        "; 
                                            $alimentos = $ordenes['precios'];
                                            $array = json_decode($alimentos, false, 512, JSON_UNESCAPED_UNICODE);
                                            // Recorre el array
                                            foreach($array as $key => $elemento){
                                                // Reemplaza los caracteres Unicode no decodificados
                                                $array[$key] = str_replace('u00d3', 'Ó', $elemento);
                                                echo "<h5>{$array[$key]}</h5>";
                                            }
                                        echo "
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class='finalH'>
                            <button class='guardar' id='guardar{$ordenes['id']}' 
                                onclick='guardarOrdendupl({$ordenes['id']})'>
                                Guardar
                            </button>
                        </div>
                        </div>
                        ";
                        echo "
                    </div>
                    </tr>
                </tbody>
                </table>
                </button>
                </div>
            </div>";
            }
            ?>
            <?php
            foreach ($_SESSION['fetch_pago'] as $ordenes) {
            echo "<div class='orden2'>
                <div class='subTittle'>
                <button class='botonMostrar' id='mostrar{$ordenes['id']}' 
                onclick='mostrar_dupl2({$ordenes['id']})' 
                style='display: flex; 
                flex-direction: column-reverse;
                background-color: transparent;
                border: none; width: 100%; height: auto; 
                justify-content: center;
                align-items: center'>
                <table class='tableElements'>
                <tbody>
                    <tr class='tableRow'>
                    <td><div>{$ordenes['fecha']}</div></td>
                    <td><div>";
                    if ($ordenes['tipo_pago'] == '0'){
                        echo "Efectivo";
                    } else if ($ordenes['tipo_pago'] == '1'){
                        echo "Transferencia";
                    } else if ($ordenes['tipo_pago'] == '2'){
                        echo "Tarjeta";
                    } else {
                        echo "{$ordenes['tipo_pago']}";
                    }
                    echo "
                    </div></td>
                    
                    <td><div id='estado2{$ordenes['id']}'>";
                    if ($ordenes['estado'] == '0'){
                        echo "Sin atender";
                    } else if ($ordenes['estado'] == '1'){
                        echo "Revisada";
                    } else if ($ordenes['estado'] == '2'){
                        echo "Rechazada";
                    } else if ($ordenes['estado'] == '3'){
                        echo "Atendida (domicilio)";
                    } else if ($ordenes['estado'] == '4'){
                        echo "Atendida (en restaurant)";
                    } else  if ($ordenes['estado'] == '5'){
                        echo "Cancelada";
                    }else {
                        echo "{$ordenes['estado']}";
                    }
                    echo "
                    </div></td>
                    <td><div>";
                    if ($ordenes['tipo_entrega'] == '0'){
                        echo "Comer en local";
                    } else if ($ordenes['tipo_entrega'] == '1'){
                        echo "Llevar a domicilio";
                    } else if ($ordenes['tipo_entrega'] == '2'){
                        echo "Recoger en local";
                    } else {
                        echo "{$ordenes['tipo_entrega']}";
                    }
                    echo "
                    </div></td>
                    <div class='subMenu' id='oculto_dupl2{$ordenes['id']}' style='display: none;'>
                        <div class='mainV'>
                            <div class='midH'>
                                <div class='subH'>
                                    <h6>Tipo de pago</h6>
                                    <h6 class='round'>
                                    ";
                                    if ($ordenes['tipo_pago'] == '0'){
                                        echo "Efectivo";
                                    } else if ($ordenes['tipo_pago'] == '1'){
                                        echo "Transferencia";
                                    } else if ($ordenes['tipo_pago'] == '2'){
                                        echo "Tarjeta";
                                    } else {
                                        echo "{$ordenes['tipo_pago']}";
                                    }
                                    echo "
                                    </h6>
                                </div>
                                <div class='subH'>
                                    <h6>Entregar a:</h6>
                                    <h6 class='round'>{$ordenes['responsable']}</h6>
                                </div>
                            </div>
                            <div class='midH'>
                                <div class='subH'>
                                    ";
                                    if ($ordenes['tipo_entrega'] == '0'){
                                        echo "
                                        <h6>No. de mesa</h6>
                                        <h6 class='round'>
                                            {$ordenes['no_mesa']}
                                        </h6>";
                                    } else if ($ordenes['tipo_entrega'] == '1'){
                                        echo "
                                        <h6>Dirección</h6>
                                        <h6 class='round'>
                                        {$ordenes['direccion']}
                                        </h6>
                                        ";
                                    }
                                echo "
                                </div>
                                <div class='subH'>
                                    <h6>Cambiar estado</h6>
                                    <select id='estadodupl2{$ordenes['id']}'>
                                        <option value='0'>Sin atender</option>
                                        <option value='1'>Atender</option>
                                        <option value='2'>Rechazar</option>
                                        <option value='3'>Completada (a domicilio)</option>
                                        <option value='4'>Completada (en restaurant)</option>
                                    </select>
                                </div>
                            </div>
                            <div class='midH'>
                                <div class='subH'>
                                    <h6>Total</h6>
                                    <h6 class='round'>
                                    {$ordenes['precio_total']}
                                    </h6>
                                </div>";
                                if ($ordenes['tipo_pago'] == '1'){
                                echo "
                                <div class='subH'>
                                    <h6>Imagen adjunta</h6>
                                    <div style='width: 20vw; height: 40vh;' >

                                    <img class='medImg' src='../imgPlus/{$ordenes['nombre_imagen']}'>
                                    </div>
                                </div>";
                                }
                                echo "
                            </div>
                            <div class='midH'>
                                <div class='innerV'>
                                    <h6>Observaciones</h6>
                                    <div class='roundContainer'>   
                                        <div class='flat'>
                                        {$ordenes['observaciones']}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class='lastH'>
                                <div class='roundContainer'>    
                                    <div class='tableV'>
                                        <div class='tableTittle'>
                                            <h5 class='elementTittle'>Alimentos</h5>
                                        </div>
                                        <div class='elementoDiv'>
                                        "; 
                                            $alimentos = $ordenes['alimentos'];
                                            $array = json_decode($alimentos, false, 512, JSON_UNESCAPED_UNICODE);
                                            // Recorre el array
                                            foreach($array as $key => $elemento){
                                                // Reemplaza los caracteres Unicode no decodificados
                                                $array[$key] = str_replace('u00d3', 'Ó', $elemento);
                                                echo "<h5>{$array[$key]}</h5>";
                                            }
                                        echo "
                                        </div>
                                    </div>
                                    <div class='tableV'>
                                        <div class='tableTittle'>
                                            <h5 class='elementTittle'>Cantidades</h5>
                                        </div>
                                        <div class='elementoDiv'>
                                        "; 
                                            $alimentos = $ordenes['cantidades'];
                                            $array = json_decode($alimentos, false, 512, JSON_UNESCAPED_UNICODE);
                                            // Recorre el array
                                            foreach($array as $key => $elemento){
                                                // Reemplaza los caracteres Unicode no decodificados
                                                $array[$key] = str_replace('u00d3', 'Ó', $elemento);
                                                echo "<h5>{$array[$key]}</h5>";
                                            }
                                        echo "
                                        </div>
                                    </div>
                                    <div class='tableV'>
                                        <div class='tableTittle'>
                                            <h5 class='elementTittle'>Precios</h5>
                                        </div>
                                        <div class='elementoDiv'>
                                        "; 
                                            $alimentos = $ordenes['precios'];
                                            $array = json_decode($alimentos, false, 512, JSON_UNESCAPED_UNICODE);
                                            // Recorre el array
                                            foreach($array as $key => $elemento){
                                                // Reemplaza los caracteres Unicode no decodificados
                                                $array[$key] = str_replace('u00d3', 'Ó', $elemento);
                                                echo "<h5>{$array[$key]}</h5>";
                                            }
                                        echo "
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class='finalH'>
                            <button class='guardar' id='guardar{$ordenes['id']}' 
                                onclick='guardarOrdendupl2({$ordenes['id']})'>
                                Guardar
                            </button>
                        </div>
                        </div>
                        ";
                        echo "
                    </div>
                    </tr>
                </tbody>
                </table>
                </button>
                </div>
            </div>";
            }
            ?>
        <script>
        document.getElementById("orden").addEventListener("click", someFunction);

        element0 = document.getElementsByClassName('orden0');
        for(var i = 0; i < element0.length; i++){
        element0[i].style.display = 'block';
        }
        element1 = document.getElementsByClassName('orden1');
        for(var i = 0; i < element1.length; i++){
        element1[i].style.display = 'none';
        }
        element2 = document.getElementsByClassName('orden2');
        for(var i = 0; i < element2.length; i++){
        element2[i].style.display = 'none';
        }

        function someFunction(event) {
        var obj = document.getElementById('orden').value;
        if (obj == '0') {
            for(var i = 0; i < element0.length; i++){
            element0[i].style.display = 'block';
            }
            element1 = document.getElementsByClassName('orden1');
            for(var i = 0; i < element1.length; i++){
            element1[i].style.display = 'none';
            }
            element2 = document.getElementsByClassName('orden2');
            for(var i = 0; i < element2.length; i++){
            element2[i].style.display = 'none';
            }
        } else if (obj == '1') {
            for(var i = 0; i < element0.length; i++){
            element0[i].style.display = 'none';
            }
            element1 = document.getElementsByClassName('orden1');
            for(var i = 0; i < element1.length; i++){
            element1[i].style.display = 'block';
            }
            element2 = document.getElementsByClassName('orden2');
            for(var i = 0; i < element2.length; i++){
            element2[i].style.display = 'none';
            }
        } else if (obj == '2') {
            for(var i = 0; i < element0.length; i++){
            element0[i].style.display = 'none';
            }
            element1 = document.getElementsByClassName('orden1');
            for(var i = 0; i < element1.length; i++){
            element1[i].style.display = 'none';
            }
            element2 = document.getElementsByClassName('orden2');
            for(var i = 0; i < element2.length; i++){
            element2[i].style.display = 'block';
            }
        }
        }
    </script>
        </div>
    </div>

</body>
</html>