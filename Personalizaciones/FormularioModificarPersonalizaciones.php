<?php
$conn = isset($conexion) ? $conexion : (isset($conexionBaseDatos) ? $conexionBaseDatos : null);

$id = isset($_GET['id']) ? trim($_GET['id']) : '';

if (empty($id) || !$conn) {
    die("Error: ID no especificado o falta conexión.");
}

$idSeguro = $conn->real_escape_string($id);
$res = mysqli_query($conn, "SELECT * FROM personalizaciones WHERE IDPersonalizacion = '$idSeguro'");
$data = mysqli_fetch_assoc($res);

if (!$data) {
    die("Error: Registro no encontrado.");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Modificar Personalización</title>
</head>
<body>
    <h2>Editar Personalización</h2>
    <form action="Personalizaciones/UpdatePersonalizaciones.php" method="POST">
        <input type="hidden" name="IDPersonalizacion" value="<?= htmlspecialchars($data['IDPersonalizacion']) ?>">
        
        <label>Descripción:</label><br>
        <textarea name="descripcion" rows="4" cols="50" required><?= htmlspecialchars($data['descripcion']) ?></textarea><br><br>
        
        <label>Costo ($):</label><br>
        <input type="number" step="0.01" name="costo" value="<?= htmlspecialchars($data['costo']) ?>" required><br><br>
        
        <button type="submit">Actualizar</button>
        <a href="index.php?accion=verPersonalizaciones">Cancelar</a>
    </form>
</body>
</html>