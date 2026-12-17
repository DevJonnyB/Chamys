<?php
    mb_internal_encoding('UTF-8');
    header('Content-Type: text/html; charset=utf-8');
    // ->Obteniendo número de ordenes
    require_once __DIR__ . '/../../conexion.php';

    // Consulta para obtener el número de ordenes
    $query = "SELECT `id` FROM `ordenes` WHERE 1;";
    $result = $conexion->query($query);

    // Almacena los IDs de las mesas disponibles en la variable de sesión
    $num_rows = mysqli_num_rows($result);


    if(empty($num_rows)){
        $_SESSION['num_rows'] = "No hay ordenes en la base de datos";
    } else {
        $_SESSION['num_rows'] = $num_rows;
    }

    // ->Obteniendo ordenes del día actual
    date_default_timezone_set('America/Mexico_City');
    $date = date('Y-m-d');
    $query = "SELECT * FROM `ordenes` WHERE DATE(fecha) = '$date' ORDER BY `id` ASC;";
    $result = $conexion->query($query);
    
    
    // Para obtener el número total de órdenes de hoy
    $num_ordenes_hoy = mysqli_num_rows($result);
    $ordenes_hoy = $result->fetch_all(MYSQLI_ASSOC);
    if(empty($num_ordenes_hoy)){
        $_SESSION['cant_ordenes_hoy'] = "No hay ordenes realizadas este día";
        $_SESSION['ordenes_hoy'] = "No hay ordenes realizadas este día";
    } else {
        $_SESSION['cant_ordenes_hoy'] = $num_ordenes_hoy;
        
        $_SESSION['ordenes_hoy'] = $ordenes_hoy;
    }

    // ->Obteniendo ordenes sin revisar
    $query = "SELECT `id`, `fecha`, `alimentos`, `cantidades`, `precios`, `tipo_pago`, `nombre_imagen`, `precio_total`, `estado`, `no_mesa`, `direccion` FROM `ordenes` WHERE estado=0;";
    $result = $conexion->query($query);
    $num_sin_revisar = mysqli_num_rows($result);
    $sin_revisar = $result->fetch_all(MYSQLI_ASSOC);
    if(empty($sin_revisar)){
        $_SESSION['cant_sin_revisar'] = "No hay ordenes en la base de datos";
        $_SESSION['sin_revisar'] = "No hay ordenes sin revisar";
    } else {
        $_SESSION['cant_sin_revisar'] = $num_sin_revisar;
        
        $_SESSION['sin_revisar'] = $sin_revisar;
    }

    // ->Consulta para obtener las mesas disponibles
    $result = $conexion->query("SELECT id FROM mesas WHERE disponible = 1");
    $num_mesas_libres = mysqli_num_rows($result);
    if(empty($num_mesas_libres)){
        $_SESSION['nume_mesas_disponibles'] = "No hay mesas disponibles";
    } else {
        $mesas_disponibles = mysqli_num_rows($result);
        $_SESSION['nume_mesas_disponibles'] = $mesas_disponibles;
    }
?>