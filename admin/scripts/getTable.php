<?php
    mb_internal_encoding('UTF-8');
    header('Content-Type: text/html; charset=utf-8');
    // ->Obteniendo número de ordenes
    require_once __DIR__ . '/../../conexion.php';


    $result = $conexion->query("SELECT * FROM `mesas` WHERE 1");

    $num_mesas_libres = mysqli_num_rows($result);
    $mesas_disponibles = $result->fetch_all(MYSQLI_ASSOC);
    $i=0;
    foreach ($mesas_disponibles as $iter) {
        if ($iter['disponible'] == '1'){
            $i+=1;
        } 
    }


    if($i == '0'){
        $_SESSION['num_mesas_libres'] = '0';
        $_SESSION['mesas_disponibles'] = $mesas_disponibles;
        
    } else {
        $_SESSION['num_mesas_libres'] = $i;
        
        $_SESSION['mesas_disponibles'] = $mesas_disponibles;
    }
?>