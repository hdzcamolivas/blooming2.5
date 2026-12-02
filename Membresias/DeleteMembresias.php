<?php
$conn = isset($conexion) ? $conexion : (isset($conexionBaseDatos) ? $conexionBaseDatos : null);

$id = isset($_GET['id']) ? trim($_GET['id']) : '';

if (!empty($id) && $conn) {
    $idSeguro = $conn->real_escape_string($id);
    $query = "DELETE FROM membresias WHERE IDMembresia = '$idSeguro'";
    
    mysqli_report(MYSQLI_REPORT_OFF);

    if(mysqli_query($conn, $query)){
        header("Location: index.php?accion=verMembresias");
        exit();
    } else {
        if (mysqli_errno($conn) == 1451) {
            echo "<script>
                    alert('No se puede eliminar la membresía porque está asignada a uno o varios usuarios.');
                    window.location.href = 'index.php?accion=verMembresias';
                  </script>";
        } else {
            echo "Error al eliminar: " . mysqli_error($conn);
        }
    }
} else {
    echo "Error: ID no válido o falta conexión.";
}
?>