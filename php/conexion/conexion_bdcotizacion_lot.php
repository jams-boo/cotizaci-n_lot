<?php
// Configuración de la base de datos
$host = 'sql201.infinityfree.com';          // IP o dominio del servidor MySQL
$usuario = 'if0_39677958';            // Usuario MySQL (asegúrate de cambiar esto en producción)
$contrasena = 'abmikpv7WOuao41';             // Contraseña del usuario (agrega una en producción)
$base_datos = 'if0_39677958_dbcotizacion_lot'; // Nombre exacto de tu base de datos

// Crear conexión
$conexion = new mysqli($host, $usuario, $contrasena, $base_datos);

// Verificar conexión
if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}

// Establecer codificación de caracteres
$conexion->set_charset("utf8mb4");

?>
