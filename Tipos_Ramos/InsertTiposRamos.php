<?php
include 'conexion.php';

$nombre = $_POST['nombre'];
$descripcion = $_POST['descripcion'];

$query = "INSERT INTO tipos_ramos (nombre, descripcion) VALUES ('$nombre', '$descripcion')";
if(mysqli_query($conexion, $query)){
    header("Location: listaTiposRamos.php");
} else {
    echo "Error: " . mysqli_error($conexion);
}
?>