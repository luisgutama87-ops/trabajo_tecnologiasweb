<?php
session_start();

// Si el usuario ya tiene una sesión activa, lo mandamos directo a su perfil
if (isset($_SESSION['cedula'])) {
    header("Location: perfil.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenido al Sistema</title>
    
        <link rel="stylesheet" href="estilos.css">

</head>
<body class="bg-inicio">

    <div class="container">
        <h1>Sistema de Gestión de Conductores</h1>
        <p>Bienvenido. Este es un sistema seguro. Por favor, inicia sesión para acceder a tu perfil privado o crea una cuenta nueva si aún no tienes una.</p>
        
        <div class="botones">
            <a href="login.php" class="btn btn-login">Iniciar Sesión</a>
            <a href="registro.php" class="btn btn-registro">Crear Cuenta</a>
        </div>
    </div>

</body>
</html>