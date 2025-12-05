<?php
// db.php
$servidor = "localhost";
$usuario = "root";       // Por defecto en XAMPP es 'root'
$password = "";          // Por defecto en XAMPP está vacío
$base_datos = "killer_chicken_db";

$conexion = mysqli_connect($servidor, $usuario, $password, $base_datos);

// Verificar conexión
if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}
?>