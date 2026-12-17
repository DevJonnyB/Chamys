<?php
        mb_internal_encoding('UTF-8');
        header('Content-Type: text/html; charset=utf-8');
        // ->Obteniendo número de ordenes
        require_once __DIR__ . '/../../conexion.php';
        date_default_timezone_set('America/Mexico_City');

        $date = date('Y-m-d');
        $query = "SELECT * FROM `ordenes` WHERE DATE(fecha) = '$date' ORDER BY `id` ASC;";
        $result = $conexion->query($query);
        
        $num_ordenes_hoy = mysqli_num_rows($result);
        $ordenes_hoy = $result->fetch_all(MYSQLI_ASSOC);
        if(empty($num_ordenes_hoy)){
            $_SESSION['cant_ordenes_hoy'] = "No hay ordenes realizadas este día";
            $_SESSION['ordenes_hoy'] = [];
        } else {
            $_SESSION['cant_ordenes_hoy'] = $num_ordenes_hoy;
            $_SESSION['ordenes_hoy'] = $ordenes_hoy;
        }

        $local = [];
        foreach ($_SESSION['ordenes_hoy'] as $ordenes) {
            if ($ordenes['tipo_entrega'] == '0'){
                $local[] = [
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
        }
        if(empty($local)){
            $local[] = [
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
        $_SESSION['orden_local'] = $local;

        $domicilio = [];
        foreach ($_SESSION['ordenes_hoy'] as $ordenes) {
            if ($ordenes['tipo_entrega'] == '1'){
                $domicilio[] = [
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
        }
        if(empty($domicilio)){
            $domicilio[] = [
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
        $_SESSION['orden_domicilio'] = $domicilio;
        
        $recoger = [];
        foreach ($_SESSION['ordenes_hoy'] as $ordenes) {
            if ($ordenes['tipo_entrega'] == '2'){
                $recoger[] = [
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
        }
        if(empty($recoger)){
            $recoger[] = [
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
        $_SESSION['orden_recoger'] = $recoger;
?>