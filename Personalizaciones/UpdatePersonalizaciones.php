<?php
include '../conexion.php';

$conn = isset($conexion) ? $conexion : (isset($conexionBaseDatos) ? $conexionBaseDatos : null);

$IDPersonalizacion = isset($_POST['IDPersonalizacion']) ? trim($_POST['IDPersonalizacion']) : '';
$descripcion       = isset($_POST['descripcion']) ? trim($_POST['descripcion']) : '';
$costo             = isset($_POST['costo']) ? trim($_POST['costo']) : '';

if (!empty($IDPersonalizacion) && !empty($descripcion) && !empty($costo) && $conn) {
    $idSeguro          = $conn->real_escape_string($IDPersonalizacion);
    $descripcionSegura = $conn->real_escape_string($descripcion);
    $costoSeguro       = $conn->real_escape_string($costo);

    $query = "UPDATE personalizaciones SET descripcion='$descripcionSegura', costo='$costoSeguro' WHERE IDPersonalizacion='$idSeguro'";
    
    if (mysqli_query($conn, $query)) {
        header("Location: ../index.php?accion=verPersonalizaciones");
        exit();
    } else {
        echo "Error al actualizar: " . mysqli_error($conn);
    }
} else {
    echo "Error: Datos incompletos.";
}
?>