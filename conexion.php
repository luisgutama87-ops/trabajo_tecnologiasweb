<?php
// Especificamos el puerto 3307 que está usando tu MySQL
$servidor = "localhost:3307"; 
$usuario = "root"; 
$clave = "";       
$base_datos = "conductores"; // El nuevo nombre de tu base

$conexion = new mysqli($servidor, $usuario, $clave, $base_datos);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
// Esto asegura que las tildes y las ñ se guarden bien
$conexion->set_charset("utf8mb4");
?>