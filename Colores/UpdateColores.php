<?php
// Incluir conexión que está en la carpeta raíz
include '../conexion.php';

$conn = isset($conexion) ? $conexion : (isset($conexionBaseDatos) ? $conexionBaseDatos : null);

$IDColor = isset($_POST['IDColor']) ? trim($_POST['IDColor']) : '';
$nombre  = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';

if (!empty($IDColor) && !empty($nombre) && $conn) {
    $idSeguro     = $conn->real_escape_string($IDColor);
    $nombreSeguro = $conn->real_escape_string($nombre);

    $query = "UPDATE colores SET nombre='$nombreSeguro' WHERE IDColor='$idSeguro'";
    
    if (mysqli_query($conn, $query)) {
        // Redireccionar al index.php con la acción correspondiente para listar colores
        header("Location: ../index.php?accion=verColores");
        exit();
    } else {
        echo "Error al actualizar: " . mysqli_error($conn);
    }
} else {
    echo "Error: Datos incompletos.";
}
?>