<?php
session_start();
require 'conexion.php';

// Si ya hay sesión activa, redirigir al perfil
if (isset($_SESSION['cedula'])) {
    header("Location: perfil.php");
    exit();
}

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $correo = trim($_POST['correo']);
    $password = $_POST['password'];

    // Buscamos al conductor en la base de datos usando el nuevo campo vehiculo_asignado
    $stmt = $conexion->prepare("SELECT cedula, nombre, password, tipo_licencia, vehiculo_asignado FROM conductores WHERE correo = ?");
    $stmt->bind_param("s", $correo);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($conductor = $resultado->fetch_assoc()) {
        // password_verify compara la contraseña escrita con el hash de la base de datos
        if (password_verify($password, $conductor['password'])) {
            // ¡Éxito! Guardamos los datos importantes en la sesión con sus respectivos ;
            $_SESSION['cedula'] = $conductor['cedula'];
            $_SESSION['nombre'] = $conductor['nombre'];
            $_SESSION['tipo_licencia'] = $conductor['tipo_licencia'];
            $_SESSION['vehiculo_asignado'] = $conductor['vehiculo_asignado'];
            
            // Redirigimos a la zona privada
            header("Location: perfil.php"); 
            exit();
        } else {
            $mensaje = "<div class='alerta alerta-error'>Contraseña incorrecta. Intente nuevamente.</div>";
        }
    } else {
        $mensaje = "<div class='alerta alerta-error'>Este correo no está registrado en el sistema.</div>";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso de Conductores</title>
   <link rel="stylesheet" href="estilos.css">
</head>
<body>

    <body class="bg-login"><div class="container">
        <h2>Acceso al Sistema</h2>
        
        <?= $mensaje ?>

        <form method="POST" action="">
            <div class="form-group">
                <label>Correo Electrónico</label>
                <input type="email" name="correo" required placeholder="correo@institucion.com">
            </div>

            <div class="form-group">
                <label>Contraseña</label>
                <input type="password" name="password" required placeholder="Ingrese su contraseña">
            </div>

            <button type="submit" class="btn btn-login">Iniciar Sesión</button>
        </form>

        <div class="enlaces">
            <p>¿No está registrado? <a href="registro.php">Registro Nuevo Conductor</a></p>
            <p><a href="index.php">Volver al inicio</a></p>
        </div>
    </div>

</body>
</html>