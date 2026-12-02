<?php
include '../conexion.php';
$conn = isset($conexion) ? $conexion : (isset($conexionBaseDatos) ? $conexionBaseDatos : null);
if (!$conn) { $conn = new mysqli('localhost', 'root', '', 'blooming'); }

$IDPromocion  = isset($_POST['IDPromocion']) ? trim($_POST['IDPromocion']) : '';
$descripcion  = isset($_POST['descripcion']) ? trim($_POST['descripcion']) : '';
$descuento    = isset($_POST['descuento']) ? trim($_POST['descuento']) : '';
$fecha_inicio = isset($_POST['fecha_inicio']) ? trim($_POST['fecha_inicio']) : '';
$fecha_fin    = isset($_POST['fecha_fin']) ? trim($_POST['fecha_fin']) : '';

if (!empty($IDPromocion) && $conn) {
    $idSeguro = $conn->real_escape_string($IDPromocion);
    $descSeguro = $conn->real_escape_string($descripcion);
    $descutoSeguro = $conn->real_escape_string($descuento);
    $fiSeguro = $conn->real_escape_string($fecha_inicio);
    $ffSeguro = $conn->real_escape_string($fecha_fin);

    $query = "UPDATE promociones SET descripcion='$descSeguro', descuento='$descutoSeguro', fecha_inicio='$fiSeguro', fecha_fin='$ffSeguro' WHERE IDPromocion='$idSeguro'";
    if (mysqli_query($conn, $query)) {
        header("Location: ../index.php?accion=verPromociones");
        exit();
    } else {
        echo "Error al actualizar: " . mysqli_error($conn);
    }
}
?>