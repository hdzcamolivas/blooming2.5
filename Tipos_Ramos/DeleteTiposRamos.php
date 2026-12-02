<?php
include 'conexion.php';

$id = $_GET['id'];

$query = "DELETE FROM tipos_ramos WHERE IDTipoRamo = $id";
if(mysqli_query($conexion, $query)){
    header("Location: listaTiposRamos.php");
} else {
    echo "Error: " . mysqli_error($conexion);
}
?>