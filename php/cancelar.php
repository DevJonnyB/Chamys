<?php
    mb_internal_encoding('UTF-8');
    header('Content-Type: text/html; charset=utf-8');
    // ->Obteniendo número de ordenes

    $id = $_POST['id'];
        
    require_once __DIR__ . '/../conexion.php';
    $result = $conexion->query("UPDATE `ordenes` SET `estado`='5' WHERE `ordenes`.`id`='{$id}';");


?>