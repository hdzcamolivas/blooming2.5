<?php
include 'conexion.php';

$IDResenia = $_POST['IDResenia'];
$comentario = $_POST['comentario'];
$fecha = $_POST['fecha'];

$query = "UPDATE resenias SET comentario='$comentario', fecha='$fecha' WHERE IDResenia=$IDResenia";
if(mysqli_query($conexion, $query)){
    header("Location: listaResenias.php");
} else {
    echo "Error: " . mysqli_error($conexion);
}
?>