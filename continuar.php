<?php
session_start();
header('Content-Type: text/html; charset=utf-8');
mb_internal_encoding('UTF-8');
$entrega = $_POST['entrega'];

// Solo asigna el valor de la mesa si la opción de entrega es 'local'
if ($entrega == 'local') {
    $mesa = $_POST['Mesa'];
    $_SESSION['mesa'] = $mesa;
} else if ($entrega == 'domicilio') {
    $direccion = $_POST['direccion'];
    $_SESSION['direccion'] = $direccion;
}

$_SESSION['entrega'] = $entrega;
switch ($entrega) {
    case 'local':
        $_SESSION['tipoEntrega'] = 'local';
        header('Location: menu.php');
        break;
    case 'domicilio':
        $_SESSION['tipoEntrega'] = 'domicilio';
        header('Location: menu.php');
        break;
    case 'recoger':
        $_SESSION['tipoEntrega'] = 'recoger';
        header('Location: menu.php');
        break;
    default:
        echo 'Opción no válida';
}
?>
