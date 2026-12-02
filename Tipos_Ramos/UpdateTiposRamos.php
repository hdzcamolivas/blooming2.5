<?php
include 'conexion.php';

$IDTipoRamo = $_POST['IDTipoRamo'];
$nombre = $_POST['nombre'];
$descripcion = $_POST['descripcion'];

$query = "UPDATE tipos_ramos SET nombre='$nombre', descripcion='$descripcion' WHERE IDTipoRamo=$IDTipoRamo";
if(mysqli_query($conexion, $query)){
    header("Location: listaTiposRamos.php");
} else {
    echo "Error: " . mysqli_error($conexion);
}
?>