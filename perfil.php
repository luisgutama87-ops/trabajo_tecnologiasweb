<?php
session_start();
require 'conexion.php';

// Seguridad: Si alguien intenta entrar aquí sin iniciar sesión, lo rebotamos al login
if (!isset($_SESSION['cedula'])) {
    header("Location: login.php");
    exit();
}

$cedula_actual = $_SESSION['cedula'];
$mensaje = "";

// Procesamos la actualización de datos si el usuario presiona "Guardar Cambios"
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['actualizar_perfil'])) {
    $nuevo_nombre = trim($_POST['nombre']);
    $nuevo_correo = trim($_POST['correo']);
    $nuevo_vehiculo = $_POST['vehiculo_asignado'];

    // Añadimos el nombre y el vehículo al UPDATE
    $stmt = $conexion->prepare("UPDATE conductores SET nombre = ?, correo = ?, vehiculo_asignado = ? WHERE cedula = ?");
    $stmt->bind_param("ssss", $nuevo_nombre, $nuevo_correo, $nuevo_vehiculo, $cedula_actual);
    
    if ($stmt->execute()) {
        // Actualizamos las variables de sesión para que se reflejen de inmediato
        $_SESSION['nombre'] = $nuevo_nombre; 
        $_SESSION['vehiculo_asignado'] = $nuevo_vehiculo;
        $mensaje = "<div class='alerta alerta-exito'>Datos actualizados correctamente.</div>";
    } else {
        $mensaje = "<div class='alerta alerta-error'>Error al actualizar. Posiblemente el correo ya esté en uso.</div>";
    }
    $stmt->close();
}

// Consultamos la base de datos para traer la información más fresca del conductor
$stmt_datos = $conexion->prepare("SELECT nombre, correo, tipo_licencia, vehiculo_asignado FROM conductores WHERE cedula = ?");
$stmt_datos->bind_param("s", $cedula_actual);
$stmt_datos->execute();
$datos_conductor = $stmt_datos->get_result()->fetch_assoc(); // <-- Cambiado a datos_conductor
$stmt_datos->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil del Conductor</title>
   <link rel="stylesheet" href="estilos.css">
</head>
<body class="bg-perfil">

    <div class="container">
        <div class="cabecera-perfil">
            <h2>Mi Perfil</h2>
            <a href="logout.php" class="btn-logout">Cerrar Sesión</a>
        </div>

        <?= $mensaje ?>

        <div class="info-estatica">
            <p><strong>Cédula:</strong> <?= htmlspecialchars($cedula_actual) ?></p>
            <p><strong>Licencia Registrada:</strong> <?= htmlspecialchars($datos_conductor['tipo_licencia']) ?></p>
        </div>

        <h3>Actualizar Datos Operativos</h3>
        <form method="POST" action="">
            <div class="form-group">
                <label>Nombres y Apellidos</label>
                <input type="text" name="nombre" value="<?= htmlspecialchars($datos_conductor['nombre']) ?>" required>
            </div>

            <div class="form-group">
                <label>Correo Electrónico de Contacto</label>
                <input type="email" name="correo" value="<?= htmlspecialchars($datos_conductor['correo']) ?>" required>
            </div>

            <div class="form-group">
                <label>Vehículo Asignado Actual</label>
                <select name="vehiculo_asignado" required>
                    <option value="Retroexcavadora New Holland B110" <?= $datos_conductor['vehiculo_asignado'] == 'Retroexcavadora New Holland B110' ? 'selected' : '' ?>>Retroexcavadora New Holland B110</option>
                    <option value="Retroexcavadora John Deere" <?= $datos_conductor['vehiculo_asignado'] == 'Retroexcavadora John Deere' ? 'selected' : '' ?>>Retroexcavadora John Deere</option>
                    <option value="Tractor Agrícola" <?= $datos_conductor['vehiculo_asignado'] == 'Tractor Agrícola' ? 'selected' : '' ?>>Tractor Agrícola</option>
                    <option value="Camioneta de Servicio" <?= $datos_conductor['vehiculo_asignado'] == 'Camioneta de Servicio' ? 'selected' : '' ?>>Camioneta de Servicio Institucional</option>
                    <option value="Sin Asignación" <?= $datos_conductor['vehiculo_asignado'] == 'Sin Asignación' ? 'selected' : '' ?>>Aún sin equipo asignado</option>
                </select>
            </div>

            <button type="submit" name="actualizar_perfil" class="btn-guardar">Guardar Cambios</button>
        </form>

        <a href="cambiar_password.php" class="enlace-password">🔐 Cambiar mi contraseña</a>
    </div>

</body>
</html>