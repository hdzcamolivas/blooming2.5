<?php
include 'conexion.php';

$IDVenta_detalle = $_POST['IDVenta_detalle'];
$IDVenta = $_POST['IDVenta'];
$IDProducto = $_POST['IDProducto'];
$cantidad = $_POST['cantidad'];
$precio_unitario = $_POST['precio_unitario'];
$descuento = $_POST['descuento'];
$importe = $_POST['importe'];

$query = "UPDATE venta_detalle 
          SET IDVenta=$IDVenta, IDProducto=$IDProducto, cantidad=$cantidad, 
              precio_unitario=$precio_unitario, descuento=$descuento, importe=$importe 
          WHERE IDVenta_detalle=$IDVenta_detalle";
if(mysqli_query($conexion, $query)){
    header("Location: listaVentaDetalle.php");
} else {
    echo "Error: " . mysqli_error($conexion);
}
?>