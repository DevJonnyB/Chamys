<?php
// Iniciar sesión
session_start();
// if (isset($_SESSION['isActiveOrder'])) {
//     if ($_SESSION['isActiveOrder'] === 'Si') {
//         echo "<script>
//             var confirmMessage = 'Ya hay una orden activa, serás redirigido al menu';
//             var userConfirmed = confirm(confirmMessage);
//             if (userConfirmed) {
//                 window.location.href = 'menu.php';
//             } else {
//                 window.location.href = 'menu.php';
//             }
//         </script>";
//     } else 
if (isset($_SESSION['isActiveOrder']) && isset($_SESSION['estado'])) {
    if ($_SESSION['estado'] === '0') {
    echo "<script>
        var confirmMessage = 'Ya hay una orden activa, serás redirigido a tu ticket';
        var userConfirmed = confirm(confirmMessage);
        if (userConfirmed) {
            window.location.href = 'ticket.php';
        } else {
            window.location.href = 'ticket.php';
        }
    </script>";
}  
} else if (isset($_SESSION['isActiveOrder']) && !isset($_SESSION['estado'])){
echo "<script>
var confirmMessage = 'Ya hay una orden activa, serás redirigido a tu ticket';
var userConfirmed = confirm(confirmMessage);
if (userConfirmed) {
    window.location.href = 'ticketLocal.php';
} else {
    window.location.href = 'ticketLocal.php';
}
</script>";
}

header('Content-Type: text/html; charset=utf-8');
mb_internal_encoding('UTF-8');
include 'php/disponibilidad.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ChamyBurguer</title>
    <link rel="stylesheet" href="styles/main.css">
</head>
<body>
    <script type='text/javascript'>
        localStorage.clear();
    </script>
    <header>
        <h2>CHAMY'S CAFE & RESTAURANT</h2>
    </header>
    <div class="paso">
        <img src="img/burguerIcon.png" alt="Icono de hamburguesa" />
    <h5>Selecciona una opci&#243;n</h5>
    </div>
    
    <form action="continuar.php" method="post" onsubmit="return validarFormulario()">
        <div>
            <input type="radio" id="local" name="entrega" value="local" <?php if ($_SESSION['mesas_disponibles'] == "No hay mesas disponibles"){echo "disabled";}?>>
            <label class="text" for="local">Comer en local</label>
            <select  name="Mesa" id="noMesa" <?php if ($_SESSION['mesas_disponibles'] == "No hay mesas disponibles"){echo "disabled";}?>>
                <?php
                    if ($_SESSION['mesas_disponibles'] == "No hay mesas disponibles"){
                        echo "<option value='null'>No hay mesas disponibles</option>";
                    } else {
                        // Verifica si hay mesas disponibles
                        if (isset($_SESSION['mesas_disponibles'])) {
                        // Genera una opción para cada mesa disponible
                        foreach ($_SESSION['mesas_disponibles'] as $mesa) {
                            echo "<option value='{$mesa['id']}'>Mesa {$mesa['id']}</option>";
                        }
                        }
                    }
                ?>
            </select>
            <label for="local">
                <img src="img/localOption.png" alt="Imagen de una mesa con una hamburguesa, papas y refresco">
            </label>
        </div>
        <div class="vertical">
            <div class="horizontal">
                <input type="radio" id="domicilio" name="entrega" value="domicilio">
                <label class="text" for="domicilio">Llevar a domicilio</label>
                <label for="domicilio">
                    <img for="domicilio" src="img/deliverOption.png" alt="Imagen de Llevar a domicilio">
                </label>
            </div>
            <div class="horizontal" id="horizontalid">
                <label for="domicilio">
                    <p>Ingrese una dirección:</p>
                    <input type="text" name="direccion">
                </label>
            </div> 
        </div>
        <div>
            <input type="radio" id="recoger" name="entrega" value="recoger">
            <label class="text" for="recoger">Recoger en local</label>
            <label for="recoger"><img src="img/pickupOption.png" alt="Imagen de Recoger en local"></label>
        </div>
        <input type="submit" value="Continuar con el pedido">
      </form>
      <script src="scripts/validar.js"></script>
</body>
</html>
