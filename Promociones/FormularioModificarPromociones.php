<?php
$conn = isset($conexion) ? $conexion : (isset($conexionBaseDatos) ? $conexionBaseDatos : null);
if (!$conn) { $conn = new mysqli('localhost', 'root', '', 'blooming'); }

$id = isset($_GET['id']) ? trim($_GET['id']) : '';
if (empty($id)) { die("Error: ID no especificado."); }

$idSeguro = $conn->real_escape_string($id);
$res = mysqli_query($conn, "SELECT * FROM promociones WHERE IDPromocion = '$idSeguro'");
$data = mysqli_fetch_assoc($res);
if (!$data) { die("Error: Registro no encontrado."); }
?>

<h2>Editar Promoción</h2>
<form action="Promociones/UpdatePromociones.php" method="POST">
    <input type="hidden" name="IDPromocion" value="<?= htmlspecialchars($data['IDPromocion']) ?>">
    <label>Descripción:</label><br>
    <input type="text" name="descripcion" value="<?= htmlspecialchars($data['descripcion']) ?>" required><br><br>
    <label>Descuento:</label><br>
    <input type="number" step="0.01" name="descuento" value="<?= htmlspecialchars($data['descuento']) ?>" required><br><br>
    <label>Fecha Inicio:</label><br>
    <input type="date" name="fecha_inicio" value="<?= htmlspecialchars($data['fecha_inicio']) ?>" required><br><br>
    <label>Fecha Fin:</label><br>
    <input type="date" name="fecha_fin" value="<?= htmlspecialchars($data['fecha_fin']) ?>" required><br><br>
    <button type="submit">Actualizar</button>
    <a href="index.php?accion=verPromociones">Cancelar</a>
</form>