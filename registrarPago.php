<?php
session_start();
date_default_timezone_set('America/Mazatlan');

$_SESSION['isActiveOrder'] = 'si';
$opcion = $_POST['tipoPago'];
if ($opcion == 'transferencia'){
    if(isset($_POST['buttonSubmit'])){
        $img_name = $_FILES['imagen']['name'];
        $tmp_img_name = $_FILES['imagen']['tmp_name'];
        $folder = 'imgPlus/';
        move_uploaded_file($tmp_img_name,$folder.$img_name);

        // Creación de los datos para ser insertados
        $fecha = date('Y-m-d H:i:s');
        $alimentos_json = json_encode($_SESSION['info']['alimentos']);
        $cantidades_json = json_encode($_SESSION['info']['cantidades']);
        $precios_json = json_encode($_SESSION['info']['precios']);
        $precioTotal = $_SESSION['precio'];

        // Elimina el símbolo del dólar y el espacio
        $precioTotalNum = str_replace(['$', ' '], '', $precioTotal);
        $tipo_pago = '1';
        $estado = '0';
        $_SESSION['estado'] = '0';
        $entrega = $_SESSION['entrega'];
        if ($entrega == 'local') {
            $mesa = $_SESSION['mesa'];
        } else if ($entrega != 'local') {
            $mesa = NULL;
        }
        $entrega = $_SESSION['entrega'];
        switch ($entrega) {
            case 'local':
                $tipo_entrega = '0';
                break;
            case 'domicilio':
                $tipo_entrega = '1';
                break;
            case 'recoger':
                $tipo_entrega = '2';
                break;
        }
        $responsable = $_POST['nombre'];
        $observaciones = $_POST['setObservaciones'];
        require_once __DIR__ . '/conexion.php';
        
        // Preparar la consulta SQL
        $stmt = $conexion->prepare("INSERT INTO `ordenes`(`fecha`, `alimentos`, `cantidades`, `precios`, `tipo_pago`, `nombre_imagen`,`precio_total`,`estado`,`no_mesa`,`direccion`,`tipo_entrega`,`responsable`,`observaciones`) VALUES (?, ?, ?, ?, ?, ?, ?,?,?,?,?,?,?)");
        
        // Vincular los parámetros a la consulta preparada
        $stmt->bind_param("sssssssssssss", $fecha, $alimentos_json, $cantidades_json, $precios_json, $tipo_pago, $img_name, $precioTotalNum,$estado,$mesa,$direccion,$tipo_entrega,$responsable,$observaciones);
        
        // Ejecutar la consulta preparada
        $stmt->execute();
        // Obtener el ID de la orden insertada
        $idOrden = $conexion->insert_id;
       
        // Almacenar el ID de la orden en la sesión
        $_SESSION['idOrden'] = $idOrden;

        header('Location: ticket.php');
    }
} else if ($opcion != 'transferencia') {
    // Creación de los datos para ser insertados
    $fecha = date('Y-m-d H:i:s');
    $alimentos_json = json_encode($_SESSION['info']['alimentos']);
    $cantidades_json = json_encode($_SESSION['info']['cantidades']);
    $precios_json = json_encode($_SESSION['info']['precios']);
    $precioTotal = $_SESSION['precio'];

    $img_name = NULL;
    // Elimina el símbolo del dólar y el espacio
    $precioTotalNum = str_replace(['$', ' '], '', $precioTotal);
    if ($opcion == 'efectivo'){
        $tipo_pago = '0';
    } else if ($opcion == 'tarjeta'){
        $tipo_pago = '2';
    }
    $estado = '0';
    $_SESSION['estado'] = '0';
    $entrega = $_SESSION['entrega'];
    if ($entrega == 'local') {
        $mesa = $_SESSION['mesa'];
    } else if ($entrega != 'local') {
        $mesa = NULL;
    }
    if ($entrega == 'domicilio') {
        $direccion = $_SESSION['direccion'];
    } else if ($entrega != 'domicilio') {
        $direccion = NULL;
    }
    $entrega = $_SESSION['entrega'];
    switch ($entrega) {
        case 'local':
            $tipo_entrega = '0';
            break;
        case 'domicilio':
            $tipo_entrega = '1';
            break;
        case 'recoger':
            $tipo_entrega = '2';
            break;
    }
    $responsable = $_POST['nombre'];
    $observaciones = $_POST['setObservaciones'];
    require_once __DIR__ . '/conexion.php';
    
    // Preparar la consulta SQL
    $stmt = $conexion->prepare("INSERT INTO `ordenes`(`fecha`, `alimentos`, `cantidades`, `precios`, `tipo_pago`, `nombre_imagen`,`precio_total`,`estado`,`no_mesa`,`direccion`,`tipo_entrega`,`responsable`,`observaciones`) VALUES (?, ?, ?, ?, ?, ?, ?,?,?,?,?,?,?)");
    
    // Vincular los parámetros a la consulta preparada
    $stmt->bind_param("sssssssssssss", $fecha, $alimentos_json, $cantidades_json, $precios_json, $tipo_pago, $img_name, $precioTotalNum,$estado,$mesa,$direccion,$tipo_entrega,$responsable,$observaciones);
    
    // Ejecutar la consulta preparada
    $stmt->execute();
    // Obtener el ID de la orden insertada
    $idOrden = $conexion->insert_id;

    // Almacenar el ID de la orden en la sesión
    $_SESSION['idOrden'] = $idOrden;

    header('Location: ticket.php');
    
}
?>
