<?php
// Datos de conexión requeridos por la actividad
$host = "localhost";
$username = "adm_webgenerator";
$password = "webgenerator2024";
$nombredb = "webgenerator";

// Crear la conexión a MySQL
$conexion = mysqli_connect($host, $username, $password, $nombredb);

// Verificar si la conexión falló
if (!$conexion) {
    die("Error al conectar con la base de datos: " . mysqli_connect_error());
}
?>
