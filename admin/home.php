<?php
    ini_set('session.gc_maxlifetime', 21600);
    session_start();
    
    if (!isset($_SESSION['logged'])) {
        echo "<script>
                var confirmMessage = 'No se ha iniciado sesión, por favor registrate';
                var userConfirmed = confirm(confirmMessage);
                if (userConfirmed) {
                    window.location.href = 'index.php';
                } else {
                    window.location.href = 'index.php';
                }
            </script>";
    }

    mb_internal_encoding('UTF-8');
    header('Content-Type: text/html; charset=utf-8');
    include 'scripts/getInfo.php';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrar ordenes</title>
    <link rel="stylesheet" href="styles/home.css">
</head>
<body>
    <?php
    $num_rows = $_SESSION['num_rows'];
    
    $num_ordenes_hoy = $_SESSION['cant_ordenes_hoy'];
    
    // foreach ($_SESSION['ordenes_hoy'] as $ordenes) {
    //     echo "<p>{$ordenes['fecha']}</p>
    //     <br>";
    // }
    $num_sin_revisar = $_SESSION['cant_sin_revisar'];
    
    // foreach ($_SESSION['sin_revisar'] as $orden) {
    //     foreach ($orden as $clave => $valor) {
    //         echo "<p>$clave: $valor</p>";
    //     }
    //     echo "<br>";
    // }
    $mesas_disponibles = $_SESSION['nume_mesas_disponibles'];
    ?>
    <div class="container">
        <div class="titulo">
            <h4>Bienvenido, seleccione una opción</h4>
        </div>
        <div class="menu">
            <div class="gridContainer">
                <div class="elemento">
                    <a class="gradient-hover-effect" href="todas.php">
                        <h5>Administrar todas las ordenes</h5>
                        <h6>
                            Ordenes en total: 
                            <?php $num_rows = $_SESSION['num_rows']; echo "$num_rows"; ?>
                        </h6>
                    </a>
                </div>
                <div class="elemento">
                    <a class="gradient-hover-effect" href="hoy.php">
                        <h5>Administrar las ordenes de hoy</h5>    
                        <h6>
                            Ordenes de hoy: 
                            <?php $num_ordenes_hoy = $_SESSION['cant_ordenes_hoy']; echo "$num_ordenes_hoy"; ?>
                        </h6>
                    </a>
                </div>
                <div class="elemento">
                    <a class="gradient-hover-effect" href="revisar.php">
                        <h5>Administrar las ordenes sin revisar</h5>
                        <h6>
                            Ordenes sin revisar: 
                            <?php $num_sin_revisar = $_SESSION['cant_sin_revisar']; echo "$num_sin_revisar"; ?>
                        </h6>
                    </a>
                </div>
                <div class="elemento">
                    <a class="gradient-hover-effect" href="mesas.php">
                        <h5>Administrar las mesas disponibles</h5>
                        <h6>
                            Mesas libres: 
                            <?php $mesas_disponibles = $_SESSION['nume_mesas_disponibles']; 
                            echo "$mesas_disponibles"; ?>
                        </h6>
                    </a>
                </div>
            </div>
        </div>
    </div>

</body>
</html>