<?php
// La conexión ya se carga desde index.php, pero mantenemos una verificación limpia
$conn = isset($conexion) ? $conexion : (isset($conexionBaseDatos) ? $conexionBaseDatos : null);

if ($conn) {
    $query = "SELECT * FROM colores";
    $resultado = mysqli_query($conn, $query);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Colores</title>
</head>
<body>
    <h2>Lista de Colores</h2>
    <!-- Redirige al formulario mediante index.php -->
    <a href="index.php?accion=verFormularioColores">Agregar Nuevo Color</a><br><br>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Acciones</th>
        </tr>
        <?php if (isset($resultado) && $resultado): ?>
            <?php while ($row = mysqli_fetch_assoc($resultado)): ?>
            <tr>
                <td><?= htmlspecialchars($row['IDColor']) ?></td>
                <td><?= htmlspecialchars($row['nombre']) ?></td>
                <td>
                    <!-- Acciones del index.php para Modificar y Eliminar -->
                    <a href="index.php?accion=modificarColores&id=<?= urlencode($row['IDColor']) ?>">Editar</a> | 
                    <a href="index.php?accion=eliminarColores&id=<?= urlencode($row['IDColor']) ?>" onclick="return confirm('¿Confirma que desea eliminar este registro?')">Eliminar</a>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php endif; ?>
    </table>
</body>
</html>