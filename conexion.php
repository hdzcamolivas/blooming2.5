<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "blooming";

$conexion = new mysqli($host, $user, $password, $database);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
?>