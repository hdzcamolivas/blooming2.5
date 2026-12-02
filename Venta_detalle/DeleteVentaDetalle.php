<?php
include 'conexion.php';

$id = $_GET['id'];

$query = "DELETE FROM venta_detalle WHERE IDVenta_detalle = $id";
if(mysqli_query($conexion, $query)){
    header("Location: listaVentaDetalle.php");
} else {
    echo "Error: " . mysqli_error($conexion);
}
?>