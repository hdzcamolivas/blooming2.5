<?php
include 'conexion.php';

$id = $_GET['id'];

$query = "DELETE FROM usuarios WHERE IDUsuario = $id";
if(mysqli_query($conexion, $query)){
    header("Location: listaUsuarios.php");
} else {
    echo "Error: " . mysqli_error($conexion);
}
?>