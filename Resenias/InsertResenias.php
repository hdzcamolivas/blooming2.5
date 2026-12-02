<?php
include 'conexion.php';

$comentario = $_POST['comentario'];
$fecha = $_POST['fecha'];

$query = "INSERT INTO resenias (comentario, fecha) VALUES ('$comentario', '$fecha')";
if(mysqli_query($conexion, $query)){
    header("Location: listaResenias.php");
} else {
    echo "Error: " . mysqli_error($conexion);
}
?>