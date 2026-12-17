<?php
    mb_internal_encoding('UTF-8');
    header('Content-Type: text/html; charset=utf-8');
    // ->Obteniendo número de ordenes

    $id = $_POST['id'];
    $valor = $_POST['valor'];
        
    require_once __DIR__ . '/../../conexion.php';
    $result = $conexion->query("UPDATE `mesas` SET `disponible`='$valor' WHERE id= '$id';");


?>