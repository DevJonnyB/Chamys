<?php
    session_start();
    header('Content-Type: text/html; charset=utf-8');
    mb_internal_encoding('UTF-8');

    // Conexión a la base de datos
    require_once __DIR__ . '/../conexion.php';
    $mysqli = $conexion;

    // Sanitización de los datos del usuario
    $user = mysqli_real_escape_string($mysqli, $_POST['user']);
    $pass = mysqli_real_escape_string($mysqli, $_POST['pass']);
    $hash = hash('sha256', $pass);

    echo "$user";
    echo "$pass";
    echo "$hash";
    // Preparación de la consulta
    $stmt = $mysqli->prepare("SELECT pass FROM usuarios WHERE name = ?");
    $stmt->bind_param("s", $user);
    $stmt->execute();

    // Ejecución de la consulta
    $result = $stmt->get_result();
    // Obtención de los resultados
    if($result->num_rows === 0) {
        header('Location: index.php');
    } else {
        $user = $result->fetch_assoc();
        $si = $user['pass'];
        if ($hash === $si){
            $_SESSION['logged'] = "si";
            header('Location: home.php');
        } 
        
    }
    $stmt->close();
?>
