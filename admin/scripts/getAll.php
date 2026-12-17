<?php
    mb_internal_encoding('UTF-8');
    header('Content-Type: text/html; charset=utf-8');
    // ->Obteniendo número de ordenes
    require_once __DIR__ . '/../../conexion.php';
    // Consulta para obtener las mesas disponibles
    $resultado = $conexion->query("SELECT * FROM `ordenes` WHERE 1");

    // Almacena los IDs de las mesas disponibles en la variable de sesión
    $num_rows_total = mysqli_num_rows($resultado);
    $ordenes_total = $resultado->fetch_all(MYSQLI_ASSOC);

    if(empty($num_ordenes_hoy)){
        $_SESSION['num_rows_total'] = "No hay ordenes realizadas este día";
        $_SESSION['ordenes_total'] = [];
    } else {
        $_SESSION['num_rows_total'] = $num_rows_total;
        $_SESSION['ordenes_total'] = $ordenes_total;
    }

    $resultado2 = $conexion->query("SELECT * FROM `ordenes` ORDER BY `ordenes`.`fecha` ASC");

    // Almacena los IDs de las mesas disponibles en la variable de sesión
    $fetch_fecha = $resultado2->fetch_all(MYSQLI_ASSOC);
    if(empty($fetch_fecha)){
        $_SESSION['fetch_fecha'] = [];
    } else {
        $_SESSION['fetch_fecha'] = $fetch_fecha;
    }
    $fecha = [];
    foreach ($_SESSION['fetch_fecha'] as $ordenes) {
        $fecha[] = [
            "tipo_entrega" => $ordenes['tipo_entrega'],
            "id" => $ordenes['id'],
            "fecha" => $ordenes['fecha'],
            "tipo_pago" => $ordenes['tipo_pago'],
            "estado" => $ordenes['estado'],
            "responsable" => $ordenes['responsable'],
            "no_mesa" => $ordenes['no_mesa'],
            "estado" => $ordenes['estado'],
            "precio_total" => $ordenes['precio_total'],
            "alimentos" => $ordenes['alimentos'],
            "cantidades" => $ordenes['cantidades'],
            "precios" => $ordenes['precios'],
            "nombre_imagen" => $ordenes['nombre_imagen'],
            "direccion" => $ordenes['direccion'],
            "observaciones" => $ordenes['observaciones']
        ];
    }
    if(empty($fetch_fecha)){
        $fecha[] = [
            "tipo_entrega" => 'No hay datos',
            "id" => "No hay datos",
            "fecha" => 'No hay datos',
            "tipo_pago" => 'No hay datos',
            "estado" => 'No hay datos',
            "responsable" => 'No hay datos',
            "no_mesa" => 'No hay datos',
            "estado" => 'No hay datos',
            "precio_total" => "No hay datos",
            "alimentos" => "No hay datos",
            "cantidades" => "No hay datos",
            "precios" => "No hay datos",
            "nombre_imagen" => "No hay datos",
            "direccion" => "No hay datos",
            "observaciones" => "No hay datos"
        ];
    }
    $_SESSION['fetch_fecha'] = $fecha;

    $resultado3 = $conexion->query("SELECT * FROM `ordenes` ORDER BY `ordenes`.`tipo_entrega` ASC");

    // Almacena los IDs de las mesas disponibles en la variable de sesión
    $fetch_entrega = $resultado3->fetch_all(MYSQLI_ASSOC);
    if(empty($fetch_entrega)){
        $_SESSION['fetch_entrega'] = [];
    } else {
        $_SESSION['fetch_entrega'] = $fetch_entrega;
    }
    $entrega = [];
    foreach ($_SESSION['fetch_entrega'] as $ordenes) {
        $entrega[] = [
            "tipo_entrega" => $ordenes['tipo_entrega'],
            "id" => $ordenes['id'],
            "fecha" => $ordenes['fecha'],
            "tipo_pago" => $ordenes['tipo_pago'],
            "estado" => $ordenes['estado'],
            "responsable" => $ordenes['responsable'],
            "no_mesa" => $ordenes['no_mesa'],
            "estado" => $ordenes['estado'],
            "precio_total" => $ordenes['precio_total'],
            "alimentos" => $ordenes['alimentos'],
            "cantidades" => $ordenes['cantidades'],
            "precios" => $ordenes['precios'],
            "nombre_imagen" => $ordenes['nombre_imagen'],
            "direccion" => $ordenes['direccion'],
            "observaciones" => $ordenes['observaciones']
        ];
    }
    if(empty($fetch_entrega)){
        $entrega[] = [
            "tipo_entrega" => 'No hay datos',
            "id" => "No hay datos",
            "fecha" => 'No hay datos',
            "tipo_pago" => 'No hay datos',
            "estado" => 'No hay datos',
            "responsable" => 'No hay datos',
            "no_mesa" => 'No hay datos',
            "estado" => 'No hay datos',
            "precio_total" => "No hay datos",
            "alimentos" => "No hay datos",
            "cantidades" => "No hay datos",
            "precios" => "No hay datos",
            "nombre_imagen" => "No hay datos",
            "direccion" => "No hay datos",
            "observaciones" => "No hay datos"
        ];
    }
    $_SESSION['fetch_entrega'] = $entrega;
    
    $resultado4 = $conexion->query("SELECT * FROM `ordenes` ORDER BY `ordenes`.`tipo_pago` ASC");

    // Almacena los IDs de las mesas disponibles en la variable de sesión
    $fetch_pago = $resultado4->fetch_all(MYSQLI_ASSOC);
    if(empty($fetch_pago)){
        $_SESSION['fetch_pago'] = [];
    } else {
        $_SESSION['fetch_pago'] = $fetch_pago;
    }
    $pago = [];
    foreach ($_SESSION['fetch_pago'] as $ordenes) {
        $pago[] = [
            "tipo_entrega" => $ordenes['tipo_entrega'],
            "id" => $ordenes['id'],
            "fecha" => $ordenes['fecha'],
            "tipo_pago" => $ordenes['tipo_pago'],
            "estado" => $ordenes['estado'],
            "responsable" => $ordenes['responsable'],
            "no_mesa" => $ordenes['no_mesa'],
            "estado" => $ordenes['estado'],
            "precio_total" => $ordenes['precio_total'],
            "alimentos" => $ordenes['alimentos'],
            "cantidades" => $ordenes['cantidades'],
            "precios" => $ordenes['precios'],
            "nombre_imagen" => $ordenes['nombre_imagen'],
            "direccion" => $ordenes['direccion'],
            "observaciones" => $ordenes['observaciones']
        ];
    }
    if(empty($fetch_pago)){
        $pago[] = [
            "tipo_entrega" => 'No hay datos',
            "id" => "No hay datos",
            "fecha" => 'No hay datos',
            "tipo_pago" => 'No hay datos',
            "estado" => 'No hay datos',
            "responsable" => 'No hay datos',
            "no_mesa" => 'No hay datos',
            "estado" => 'No hay datos',
            "precio_total" => "No hay datos",
            "alimentos" => "No hay datos",
            "cantidades" => "No hay datos",
            "precios" => "No hay datos",
            "nombre_imagen" => "No hay datos",
            "direccion" => "No hay datos",
            "observaciones" => "No hay datos"
        ];
    }
    $_SESSION['fetch_pago'] = $pago;

?>