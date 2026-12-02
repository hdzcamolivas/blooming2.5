<?php
include '../conexion.php';

$conn = isset($conexion) ? $conexion : (isset($conexionBaseDatos) ? $conexionBaseDatos : null);

$IDMembresia = isset($_POST['IDMembresia']) ? trim($_POST['IDMembresia']) : '';
$nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
$descripcion = isset($_POST['descripcion']) ? trim($_POST['descripcion']) : '';
$fecha_inicio = isset($_POST['fecha_inicio']) ? trim($_POST['fecha_inicio']) : '';
$fecha_fin = isset($_POST['fecha_fin']) ? trim($_POST['fecha_fin']) : '';

if (!empty($IDMembresia) && $conn) {
    $idSeguro = $conn->real_escape_string($IDMembresia);
    $nombreSeguro = $conn->real_escape_string($nombre);
    $descSeguro = $conn->real_escape_string($descripcion);
    $fiSeguro = $conn->real_escape_string($fecha_inicio);
    $ffSeguro = $conn->real_escape_string($fecha_fin);

    $query = "UPDATE membresias 
              SET nombre='$nombreSeguro', descripcion='$descSeguro', fecha_inicio='$fiSeguro', fecha_fin='$ffSeguro' 
              WHERE IDMembresia='$idSeguro'";
              
    if(mysqli_query($conn, $query)){
        header("Location: ../index.php?accion=verMembresias");
        exit();
    } else {
        echo "Error al actualizar: " . mysqli_error($conn);
    }
} else {
    echo "Error: Datos incompletos.";
}
?>