<?php
$conn = isset($conexion) ? $conexion : (isset($conexionBaseDatos) ? $conexionBaseDatos : null);

$id = isset($_GET['id']) ? trim($_GET['id']) : '';

if (!empty($id) && $conn) {
    $idSeguro = $conn->real_escape_string($id);
    $query = "DELETE FROM personalizaciones WHERE IDPersonalizacion = '$idSeguro'";
    
    mysqli_report(MYSQLI_REPORT_OFF);

    if (mysqli_query($conn, $query)) {
        header("Location: index.php?accion=verPersonalizaciones");
        exit();
    } else {
        if (mysqli_errno($conn) == 1451) {
            echo "<script>
                    alert('No se puede eliminar esta personalización porque está ligada a un pedido o venta.');
                    window.location.href = 'index.php?accion=verPersonalizaciones';
                  </script>";
        } else {
            echo "Error al eliminar: " . mysqli_error($conn);
        }
    }
} else {
    echo "Error: No se recibió un ID válido.";
}
?>