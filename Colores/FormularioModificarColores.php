<?php
// Utilizar la conexión disponible cargada desde index.php
$conn = isset($conexion) ? $conexion : (isset($conexionBaseDatos) ? $conexionBaseDatos : null);

$id = isset($_GET['id']) ? trim($_GET['id']) : '';

if (empty($id) || !$conn) {
    die("Error: ID no especificado o falta conexión.");
}

$idSeguro = $conn->real_escape_string($id);
$res = mysqli_query($conn, "SELECT * FROM colores WHERE IDColor = '$idSeguro'");
$data = mysqli_fetch_assoc($res);

if (!$data) {
    die("Error: Registro no encontrado.");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Modificar Color</title>
</head>
<body>
    <h2>Editar Color</h2>
    <!-- Se agrega la subcarpeta Colores/ al action -->
    <form action="Colores/UpdateColores.php" method="POST">
        <input type="hidden" name="IDColor" value="<?= htmlspecialchars($data['IDColor']) ?>">
        
        <label>Nombre:</label><br>
        <input type="text" name="nombre" value="<?= htmlspecialchars($data['nombre']) ?>" required><br><br>
        
        <button type="submit">Actualizar</button>
        <!-- Redirige a la lista mediante el index.php -->
        <a href="index.php?accion=verColores">Cancelar</a>
    </form>
</body>
</html>