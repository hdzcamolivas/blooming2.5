<?php
include '../conexion.php';

$conn = isset($conexion) ? $conexion : (isset($conexionBaseDatos) ? $conexionBaseDatos : null);

$descripcion = isset($_POST['descripcion']) ? trim($_POST['descripcion']) : '';
$costo       = isset($_POST['costo']) ? trim($_POST['costo']) : '';

if (!empty($descripcion) && !empty($costo) && $conn) {
    $descripcionSegura = $conn->real_escape_string($descripcion);
    $costoSeguro       = $conn->real_escape_string($costo);

    $query = "INSERT INTO personalizaciones (descripcion, costo) VALUES ('$descripcionSegura', '$costoSeguro')";
    
    if (mysqli_query($conn, $query)) {
        header("Location: ../index.php?accion=verPersonalizaciones");
        exit();
    } else {
        echo "Error al registrar: " . mysqli_error($conn);
    }
} else {
    echo "Error: Todos los campos son obligatorios o falta conexión.";
}
?>