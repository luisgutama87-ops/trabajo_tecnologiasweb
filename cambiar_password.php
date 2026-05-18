<?php
session_start();
require 'conexion.php';

// Seguridad: Redirigir al login si no hay sesión activa
if (!isset($_SESSION['cedula'])) {
    header("Location: login.php");
    exit();
}

$cedula_usuario = $_SESSION['cedula'];
$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $password_actual = $_POST['password_actual'];
    $password_nuevo = $_POST['password_nuevo'];
    $password_confirmar = $_POST['password_confirmar'];

    // Validar que los campos no estén vacíos
    if (empty($password_actual) || empty($password_nuevo) || empty($password_confirmar)) {
        $mensaje = "<div class='alerta alerta-error'>Todos los campos son obligatorios.</div>";
    } 
    // Validar que la nueva contraseña coincida con la confirmación
    elseif ($password_nuevo !== $password_confirmar) {
        $mensaje = "<div class='alerta alerta-error'>La nueva contraseña y la confirmación no coinciden.</div>";
    } 
    // Validar longitud mínima
    elseif (strlen($password_nuevo) < 8) {
        $mensaje = "<div class='alerta alerta-error'>La nueva contraseña debe tener al menos 8 caracteres.</div>";
    } else {
        // 1. Obtener la contraseña actual guardada en la base de datos
        $stmt = $conexion->prepare("SELECT password FROM conductores WHERE cedula = ?");
        $stmt->bind_param("s", $cedula_usuario);
        $stmt->execute();
        $resultado = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($resultado) {
            // 2. Verificar si la contraseña actual ingresada es correcta
            if (password_verify($password_actual, $resultado['password'])) {
                
                // 3. Encriptar la nueva contraseña
                $nuevo_hash = password_hash($password_nuevo, PASSWORD_DEFAULT);

                // 4. Actualizar en la base de datos
                $stmt_update = $conexion->prepare("UPDATE conductores SET password = ? WHERE cedula = ?");
                $stmt_update->bind_param("ss", $nuevo_hash, $cedula_usuario);

                if ($stmt_update->execute()) {
                    $mensaje = "<div class='alerta alerta-exito'>Contraseña actualizada con éxito.</div>";
                } else {
                    $mensaje = "<div class='alerta alerta-error'>Error al actualizar la contraseña en el sistema.</div>";
                }
                $stmt_update->close();
            } else {
                $mensaje = "<div class='alerta alerta-error'>La contraseña actual es incorrecta.</div>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cambiar Contraseña</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body class="bg-perfil">

    <div class="container">
        <h2>🔒 Cambiar Contraseña</h2>
        
        <?= $mensaje ?>

        <form method="POST" action="">
            <div class="form-group">
                <label>Contraseña Actual</label>
                <input type="password" name="password_actual" required placeholder="Ingrese su contraseña actual">
            </div>

            <div class="form-group">
                <label>Nueva Contraseña</label>
                <input type="password" name="password_nuevo" required minlength="8" placeholder="Mínimo 8 caracteres">
            </div>

            <div class="form-group">
                <label>Confirmar Nueva Contraseña</label>
                <input type="password" name="password_confirmar" required minlength="8" placeholder="Repita la nueva contraseña">
            </div>

            <button type="submit" class="btn-guardar">Actualizar Contraseña</button>
            <a href="perfil.php" class="btn-volver" style="display: block; text-align: center; margin-top: 15px;">Volver al Perfil</a>
        </form>
    </div>

</body>
</html>