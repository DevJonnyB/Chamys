<?php
    session_start();
    mb_internal_encoding('UTF-8');
    header('Content-Type: text/html; charset=utf-8');
    
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión</title>
    <link rel="stylesheet" href="styles/login.css">
</head>
<body>
    <div class="cover">
        <div>
            <img src="../img/logo.webp" alt="Logotipo">
            <div class="text">
                <h5>
                    Para usar esta página usa una computadora, 
                    los dispositivos móviles no están soportados
                </h5>
            </div>
            <img src="../img\display viewport.webp" alt="Logotipo">
        </div>
    </div>
    <div class="content">
        <div class="menu">
            <form action="validar.php" method="post">
                <img src="../img/logo.webp" alt="Logotipo">
                <h5>Inicio de sesión</h5>
                <input type="text" name="user" placeholder="Usuario">
                <input type="password" name="pass" placeholder="Contraseña">
                <input type="submit" value="Ingresar">
            </form>
        </div>
    </div>
    
</body>
</html>