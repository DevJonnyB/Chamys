<?php
header('Content-Type: text/html; charset=utf-8');
mb_internal_encoding('UTF-8');
// Conexión a la base de datos
require_once __DIR__ . '/../conexion.php';

// Consulta para obtener las mesas disponibles
$resultadoBebidas = $conexion->query("SELECT `id`, `id_comida`, `tipo`, `precio`, `descripcion` FROM `infoBebidas` WHERE 1");

// Almacena los IDs de las mesas disponibles en la variable de sesión
$_SESSION['fetchedInfoBebidas'] = $resultadoBebidas->fetch_all(MYSQLI_ASSOC);
$conexion->set_charset("utf8mb4");
?>