<?php
require 'conexion.php';
$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cedula = trim($_POST['cedula']);
    $nombre = trim($_POST['nombre']);
    $correo = trim($_POST['correo']);
    $password = $_POST['password'];
    $tipo_licencia = $_POST['tipo_licencia'];
    $vehiculo_asignado = $_POST['vehiculo_asignado'];

    // 1. Validar si el correo ya existe para no duplicar conductores
    $stmt_check = $conexion->prepare("SELECT cedula FROM conductores WHERE correo = ?");
    $stmt_check->bind_param("s", $correo);
    $stmt_check->execute();
    $stmt_check->store_result();

    if ($stmt_check->num_rows > 0) {
        $mensaje = "<div class='alerta alerta-error'>El correo ya está registrado en el sistema.</div>";
    } else {
        // 2. Encriptar la contraseña
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        // 3. Insertar el nuevo conductor con el nombre correcto de la columna 
        $stmt_insert = $conexion->prepare("INSERT INTO conductores (cedula, nombre, correo, password, tipo_licencia, vehiculo_asignado) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt_insert->bind_param("ssssss", $cedula, $nombre, $correo, $password_hash, $tipo_licencia, $vehiculo_asignado);

        if ($stmt_insert->execute()) {
            $mensaje = "<div class='alerta alerta-exito'>Conductor registrado con éxito. <br><br> <a href='login.php' class='btn btn-login'>Ir al Login</a></div>";
        } else {
            $mensaje = "<div class='alerta alerta-error'>Error al registrar conductor.</div>";
        }
        $stmt_insert->close();
    }
    $stmt_check->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Conductores</title>
  <link rel="stylesheet" href="estilos.css">
</head>
<body class="bg-registro">

    <div class="container">
        <h2>Registro Nuevo Conductor</h2>
        
        <?= $mensaje ?>

        <form method="POST" action="">
            <div class="form-group">
                <label>Cédula de Identidad</label>
                <input type="text" name="cedula" required maxlength="10" placeholder="Ej: 1101234567">
            </div>

            <div class="form-group">
                <label>Nombres y Apellidos</label>
                <input type="text" name="nombre" required placeholder="Nombre completo del conductor">
            </div>

            <div class="form-group">
                <label>Correo Electrónico</label>
                <input type="email" name="correo" required placeholder="correo@institucion.com">
            </div>

            <div class="form-group">
                <label>Tipo de Licencia</label>
                <select name="tipo_licencia" required>
                    <option value="">Seleccione una opción...</option>
                    <option value="Tipo C">Tipo C (Vehículos livianos)</option>
                    <option value="Tipo E">Tipo E (Camiones/Tráilers)</option>
                    <option value="Tipo G">Tipo G (Maquinaria agrícola/pesada)</option>
                </select>
            </div>

            <div class="form-group">
                <label>Vehículo Asignado</label>
                <select name="vehiculo_asignado" required>
                    <option value="">Seleccione el equipo principal...</option>
                    <option value="Retroexcavadora New Holland B110">Retroexcavadora New Holland B110</option>
                    <option value="Retroexcavadora John Deere">Retroexcavadora John Deere</option>
                    <option value="Tractor Agrícola">Tractor Agrícola</option>
                    <option value="Camioneta de Servicio">Camioneta de Servicio Institucional</option>
                    <option value="Sin Asignación">Aún sin equipo asignado</option>
                </select>
            </div>

            <div class="form-group">
                <label>Contraseña de Acceso</label>
                <input type="password" name="password" required minlength="8" placeholder="Mínimo 8 caracteres">
            </div>

            <button type="submit" class="btn btn-registro">Guardar Conductor</button>
            <a href="index.php" class="btn btn-volver">Volver al Inicio</a>
        </form>
    </div>

</body>
</html>