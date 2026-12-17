<?php
    mb_internal_encoding('UTF-8');
    header('Content-Type: text/html; charset=utf-8');
    // ->Obteniendo número de ordenes
    require_once __DIR__ . '/../../conexion.php';

    $query = "SELECT * FROM `ordenes` WHERE estado = '0';";
    $result = $conexion->query($query);
    $num_sin_revisar = mysqli_num_rows($result);
    $sin_revisar = $result->fetch_all(MYSQLI_ASSOC);
    
    
    

    if(empty($sin_revisar)){
        $keys = ["id", "fecha", "alimentos", "cantidades", "precios", "tipo_pago", "nombre_imagen", "precio_total", "estado", "no_mesa", "direccion", "tipo_entrega"];
        $default_value = 'No hay datos';
        
        $default_array = array_fill_keys($keys, $default_value);
        
        $sin_revisar = [$default_array]; // Esto hace que $sin_revisar sea un array de arrays
        
        $_SESSION['cant_sin_revisar'] = "No hay ordenes en la base de datos";
        $_SESSION['sin_revisar1'] = $sin_revisar;
        
    } else {
        $_SESSION['cant_sin_revisar'] = $num_sin_revisar;
        
        $_SESSION['sin_revisar1'] = $sin_revisar;
    }
    $si =$_SESSION['sin_revisar1'];

    // $array_sin_revisar = [];
    // foreach ($_SESSION['sin_revisar'] as $ordenes) {
    //     $array_sin_revisar[] = [
    //         "tipo_entrega" => $ordenes['tipo_entrega'],
    //         "fecha" => $ordenes['fecha'],
    //         "tipo_pago" => $ordenes['tipo_pago'],
    //         "estado" => $ordenes['estado']
    //     ];
    // }
    // if(empty($recoger)){
    //     $array_sin_revisar[] = [
    //         "tipo_entrega" => 'No hay datos',
    //         "fecha" => 'No hay datos',
    //         "tipo_pago" => 'No hay datos',
    //         "estado" => 'No hay datos'
    //     ];
    // }
    // $_SESSION['sin_revisar1'] = $array_sin_revisar;
    // $si = "<br>";
    // echo "$si";
    // var_dump($array_sin_revisar);
?>