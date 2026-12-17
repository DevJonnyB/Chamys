<?php
header('Content-Type: text/html; charset=utf-8');
mb_internal_encoding('UTF-8');
// Conexión a la base de datos
require_once __DIR__ . '/../conexion.php';

// Consulta para obtener las mesas disponibles
$resultado = $conexion->query("SELECT id FROM mesas WHERE disponible = 1");

// Almacena los IDs de las mesas disponibles en la variable de sesión
$mesas_disponibles = $resultado->fetch_all(MYSQLI_ASSOC);

if(empty($mesas_disponibles)){
    $_SESSION['mesas_disponibles'] = "No hay mesas disponibles";
} else {
    $_SESSION['mesas_disponibles'] = $mesas_disponibles;
}

?>
