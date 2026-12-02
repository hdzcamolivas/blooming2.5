<?php
$conn = isset($conexion) ? $conexion : (isset($conexionBaseDatos) ? $conexionBaseDatos : null);
if (!$conn) { $conn = new mysqli('localhost', 'root', '', 'blooming'); }

$id = isset($_GET['id']) ? trim($_GET['id']) : '';

if (!empty($id) && $conn) {
    $idSeguro = $conn->real_escape_string($id);
    $query = "DELETE FROM promociones WHERE IDPromocion = '$idSeguro'";
    if (mysqli_query($conn, $query)) {
        header("Location: index.php?accion=verPromociones");
        exit();
    } else {
        echo "Error al eliminar: " . mysqli_error($conn);
    }
}
?>