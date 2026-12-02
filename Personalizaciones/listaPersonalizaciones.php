<?php
$conn = isset($conexion) ? $conexion : (isset($conexionBaseDatos) ? $conexionBaseDatos : null);

if ($conn) {
    $query = "SELECT * FROM personalizaciones";
    $resultado = mysqli_query($conn, $query);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Personalizaciones</title>
</head>
<body>
    <h2>Lista de Personalizaciones</h2>
    <a href="index.php?accion=verFormularioPersonalizaciones">Agregar Nueva Personalización</a><br><br>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Descripción</th>
            <th>Costo</th>
            <th>Acciones</th>
        </tr>
        <?php if (isset($resultado) && $resultado): ?>
            <?php while ($row = mysqli_fetch_assoc($resultado)): ?>
            <tr>
                <td><?= htmlspecialchars($row['IDPersonalizacion']) ?></td>
                <td><?= htmlspecialchars($row['descripcion']) ?></td>
                <td>$<?= htmlspecialchars(number_format($row['costo'], 2)) ?></td>
                <td>
                    <a href="index.php?accion=modificarPersonalizaciones&id=<?= urlencode($row['IDPersonalizacion']) ?>">Editar</a> | 
                    <a href="index.php?accion=eliminarPersonalizaciones&id=<?= urlencode($row['IDPersonalizacion']) ?>" onclick="return confirm('¿Confirma que desea eliminar este registro?')">Eliminar</a>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php endif; ?>
    </table>
</body>
</html>