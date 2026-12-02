<?php
$conn = isset($conexion) ? $conexion : (isset($conexionBaseDatos) ? $conexionBaseDatos : null);

$id = isset($_GET['id']) ? trim($_GET['id']) : '';

if (!empty($id) && $conn) {
    $idSeguro = $conn->real_escape_string($id);
    $query = "DELETE FROM colores WHERE IDColor = '$idSeguro'";
    
    // Desactivar la excepción automática de mysqli para manejar el error manualmente
    mysqli_report(MYSQLI_REPORT_OFF);

    if (mysqli_query($conn, $query)) {
        header("Location: index.php?accion=verColores");
        exit();
    } else {
        // Código de error 1451 es para restricciones de Clave Foránea (Foreign Key)
        if (mysqli_errno($conn) == 1451) {
            echo "<script>
                    alert('No se puede eliminar este color porque está asignado a un diseño o flor existente.');
                    window.location.href = 'index.php?accion=verColores';
                  </script>";
        } else {
            echo "Error al eliminar: " . mysqli_error($conn);
        }
    }
} else {
    echo "Error: No se recibió un ID válido.";
}
?>