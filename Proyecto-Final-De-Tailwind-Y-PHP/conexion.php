<?php
// Datos de conexión por defecto de XAMPP
$servidor = "localhost";
$usuario = "root";       // Usuario por defecto
$password = "";          // En XAMPP la contraseña suele estar vacía
$db = "killer_chicken_db";  // El nombre de la base de datos que creamos en el Paso 1

// Crear conexión
$conexion = new mysqli($servidor, $usuario, $password, $db);

// Verificar si hubo error
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
?>