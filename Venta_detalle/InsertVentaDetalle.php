<?php
include 'conexion.php';

$IDVenta = $_POST['IDVenta'];
$IDProducto = $_POST['IDProducto'];
$cantidad = $_POST['cantidad'];
$precio_unitario = $_POST['precio_unitario'];
$descuento = $_POST['descuento'];
$importe = $_POST['importe'];

$query = "INSERT INTO venta_detalle (IDVenta, IDProducto, cantidad, precio_unitario, descuento, importe) 
          VALUES ($IDVenta, $IDProducto, $cantidad, $precio_unitario, $descuento, $importe)";
if(mysqli_query($conexion, $query)){
    header("Location: listaVentaDetalle.php");
} else {
    echo "Error: " . mysqli_error($conexion);
}
?>