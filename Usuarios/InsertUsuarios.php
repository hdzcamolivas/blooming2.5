<?php
include 'conexion.php';

$nombre_usuario = $_POST['nombre_usuario'];
$contrasenia = $_POST['contrasenia'];

$query = "INSERT INTO usuarios (nombre_usuario, contrasenia) VALUES ('$nombre_usuario', '$contrasenia')";
if(mysqli_query($conexion, $query)){
    header("Location: listaUsuarios.php");
} else {
    echo "Error: " . mysqli_error($conexion);
}
?>