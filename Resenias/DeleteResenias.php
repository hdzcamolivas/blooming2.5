<?php
include 'conexion.php';

$id = $_GET['id'];

$query = "DELETE FROM resenias WHERE IDResenia = $id";
if(mysqli_query($conexion, $query)){
    header("Location: listaResenias.php");
} else {
    echo "Error: " . mysqli_error($conexion);
}
?>