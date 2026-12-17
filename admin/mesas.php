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
    include 'scripts/getTable.php';
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todas las ordenes</title>
    <link rel="stylesheet" href="styles/main.css">
    <script src="scripts\funciones.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
</head>
<body>
    <div class="header">
        <div class="iconContainer">
            <a href="https://chamyburguereats.webcindario.com/admin/home.php">
                <img src="../img/arrowBack.svg" alt="">
            </a>
        </div>
        <div class="tittle">
            <h5>
                Mesas libres: 
                <?php $num_rows = $_SESSION['num_mesas_libres']; echo "$num_rows"; ?>
            </h5>
        </div>
    </div>
    <div class="content">
        <div class="mainTitle">
            <div class="table">
                <table>
                    <thead>
                        <tr>
                            <th>Número de mesa</th>
                            <th>¿Disponible?</th>
                        </tr>
                    </thead>
                </table>
            </div>
            <?php
            foreach ($_SESSION['mesas_disponibles'] as $info) {
                echo "<div class='orden'>
                    <div class='subTittle'>
                    <button class='botonMostrar' id='mostrar{$info['id']}' 
                    onclick='mostrar({$info['id']})' 
                    style='display: flex; 
                    flex-direction: column-reverse;
                    background-color: transparent;
                    border: none; width: 100%; height: auto; 
                    justify-content: center;
                    align-items: center'>
                    <table class='tableElements'>
                    <tbody>
                        <tr class='tableRow' id='tableRow{$info['id']}'>
                        <td><div>{$info['id']}</div></td>
                        <td><div id='dis{$info['id']}'>";
                        if ($info['disponible'] == '0'){
                            echo "No";
                        } else if ($info['disponible'] == '1'){
                            echo "Si";
                        }
                        echo "
                        </div></td>                    
                        <div class='subMenu' id='oculto{$info['id']}' style='display: none;'>
                        <h6>Cambiar disponibilidad</h6>
                        <select id='estado{$info['id']}'>
                            <option value='0'>No</option>
                            <option value='1'>Si</option>
                        </select>
                        <button class='guardar' id='guardar{$info['id']}' 
                        onclick='guardar({$info['id']})'>
                            Guardar
                        </button>
                        </div>
                        </tr>
                    </tbody>
                    </div>
                    </table>
                    </button>
                </div>";
            }
            ?>
        </div>
    </div>

</body>
</html>
