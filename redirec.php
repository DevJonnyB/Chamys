<?php
session_start();
header('Content-Type: text/html; charset=utf-8');
mb_internal_encoding('UTF-8');
date_default_timezone_set('America/Mazatlan');
$_SESSION['isButton'] = $_POST['isButton'];
if ($_POST['isButton'] == "Si") {
    if ($_SESSION['tipoEntrega'] != 'local') {
        $_SESSION['info'] = json_decode($_POST['info'], true);
        $_SESSION['precio'] = $_POST['precio'];

        $infoDivProductos = $_POST['infoDivProductos'];
        $_SESSION['infoDivProductos'] = $infoDivProductos;
        header('Location: pago.php');
    } else if ($_SESSION['tipoEntrega'] == 'local') {
        $_SESSION['isActiveOrder'] = 'si';
        $_SESSION['info'] = json_decode($_POST['info'], true);
        $_SESSION['precio'] = $_POST['precio'];
        $infoDivProductos = $_POST['infoDivProductos'];
        $_SESSION['infoDivProductos'] = $infoDivProductos;

        $mesa = $_SESSION['mesa'];

        require_once __DIR__ . '/conexion.php';
        
        $stmt = $conexion->prepare("UPDATE `mesas` SET `disponible` = 0 WHERE `id` = ?;");
        $stmt->bind_param("s",$mesa);
        $stmt->execute();
        
        // Registro inicial
        $_SESSION['isActiveOrder'] = 'si';
        // Creación de los datos para ser insertados
        $fecha = date('Y-m-d H:i:s');
        $alimentos_json = json_encode($_SESSION['info']['alimentos']);
        $cantidades_json = json_encode($_SESSION['info']['cantidades']);
        $precios_json = json_encode($_SESSION['info']['precios']);
        $tipo_pago = NULL;
        $img_name = 'default.png';
        $precioTotal = $_SESSION['precio'];
        $precioTotalNum = str_replace(['$', ' '], '', $precioTotal);
        $estado = '0';
        $entrega = $_SESSION['entrega'];
        if ($entrega == 'local') {
            $mesa = $_SESSION['mesa'];
        } else if ($entrega != 'local') {
            $mesa = NULL;
        }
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
        $responsable = 'Mesa número '.$mesa;
        $observaciones = $_POST['setObservaciones'];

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
        header('Location: ticketLocal.php');
    } 
}
?>
