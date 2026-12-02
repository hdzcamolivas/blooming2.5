<?php
// Al ser procesado desde index.php, la ruta de la conexión está en el directorio raíz
include '../conexion.php'; 

$nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';

if (!empty($nombre)) {
    // Si la conexión en conexion.php usa la variable $conexion o $conexionBaseDatos, asegúrate que coincida
    $conn = isset($conexion) ? $conexion : $conexionBaseDatos;
    
    $nombreSeguro = $conn->real_escape_string($nombre);
    $query = "INSERT INTO colores (nombre) VALUES ('$nombreSeguro')";
    
    if (mysqli_query($conn, $query)) {
        // Redirecciona al index.php indicando la acción para ver la lista de colores
        header("Location: ../index.php?accion=verColores");
        exit();
    } else {
        echo "Error al registrar: " . mysqli_error($conn);
    }
} else {
    echo "Error: El nombre del color no puede estar vacío.";
}
?>