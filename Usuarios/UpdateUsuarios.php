<?php
include 'conexion.php';

$IDUsuario = $_POST['IDUsuario'];
$nombre_usuario = $_POST['nombre_usuario'];
$contrasenia = $_POST['contrasenia'];

$query = "UPDATE usuarios SET nombre_usuario='$nombre_usuario', contrasenia='$contrasenia' WHERE IDUsuario=$IDUsuario";
if(mysqli_query($conexion, $query)){
    header("Location: listaUsuarios.php");
} else {
    echo "Error: " . mysqli_error($conexion);
}
?>