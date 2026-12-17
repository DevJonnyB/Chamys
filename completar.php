<?php
session_start();
date_default_timezone_set('America/Mazatlan');

$_SESSION['isActiveOrder'] = 'si';
// Creación de los datos para ser insertados
$fecha = date('Y-m-d H:i:s');
$alimentos_json = json_encode($_SESSION['info']['alimentos']);
$cantidades_json = json_encode($_SESSION['info']['cantidades']);
$precios_json = json_encode($_SESSION['info']['precios']);
$tipo_pago = $_POST['tipoPago'];
switch ($tipo_pago) {
    case 'efectivo':
        $tipo_pago = '0';
        break;
    case 'transferencia':
        $tipo_pago = '1';
        break;
    case 'tarjeta':
        $tipo_pago = '2';
        break;
}
$img_name = 'default.png';
$precioTotal = $_SESSION['precio'];
$precioTotalNum = str_replace(['$', ' '], '', $precioTotal);
$estado = '4';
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
$responsable = $_POST['nombre'];
$idOrden = $_SESSION['idOrden'];
require_once __DIR__ . '/conexion.php';

// Preparar la consulta SQL
$stmt = $conexion->prepare("UPDATE `ordenes` SET `tipo_pago`=?, `estado`=?, `responsable`=? WHERE `id`=?");
$stmt->bind_param("ssss", $tipo_pago,$estado,$responsable,$idOrden);

// Ejecutar la consulta preparada
$stmt->execute();


$stmt = $conexion->prepare("UPDATE `mesas` SET `disponible` = 1 WHERE `id` = ?;");
$stmt->bind_param("s",$mesa);
$stmt->execute();
session_destroy();
header('Location: index.php');
?>
