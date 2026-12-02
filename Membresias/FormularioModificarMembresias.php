<?php
$conn = isset($conexion) ? $conexion : (isset($conexionBaseDatos) ? $conexionBaseDatos : null);

$id = isset($_GET['id']) ? trim($_GET['id']) : '';

if (empty($id) || !$conn) {
    die("Error: ID no especificado o falta conexión.");
}

$idSeguro = $conn->real_escape_string($id);
$res = mysqli_query($conn, "SELECT * FROM membresias WHERE IDMembresia = '$idSeguro'");
$data = mysqli_fetch_assoc($res);

if (!$data) {
    die("Error: Registro no encontrado.");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Modificar Membresía</title>
</head>
<body>
    <h2>Editar Membresía</h2>
    <!-- Se agrega Membresias/ al action -->
    <form action="Membresias/UpdateMembresias.php" method="POST">
        <input type="hidden" name="IDMembresia" value="<?= htmlspecialchars($data['IDMembresia']) ?>">
        
        <label>Nombre:</label><br>
        <input type="text" name="nombre" value="<?= htmlspecialchars($data['nombre']) ?>" required><br>
        <label>Descripción:</label><br>
        <input type="text" name="descripcion" value="<?= htmlspecialchars($data['descripcion']) ?>" required><br>
        <label>Fecha Inicio:</label><br>
        <input type="date" name="fecha_inicio" value="<?= htmlspecialchars($data['fecha_inicio']) ?>" required><br>
        <label>Fecha Fin:</label><br>
        <input type="date" name="fecha_fin" value="<?= htmlspecialchars($data['fecha_fin']) ?>" required><br><br>
        
        <button type="submit">Actualizar</button>
        <a href="index.php?accion=verMembresias">Cancelar</a>
    </form>
</body>
</html>