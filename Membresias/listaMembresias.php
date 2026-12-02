<?php
$conn = isset($conexion) ? $conexion : (isset($conexionBaseDatos) ? $conexionBaseDatos : null);

if ($conn) {
    $query = "SELECT * FROM membresias";
    $resultado = mysqli_query($conn, $query);
}
?>
<h2>Lista de Membresías</h2>
<a href="index.php?accion=verFormularioMembresias">Agregar Nueva Membresía</a><br><br>
<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Descripción</th>
        <th>Fecha Inicio</th>
        <th>Fecha Fin</th>
        <th>Acciones</th>
    </tr>
    <?php if (isset($resultado) && $resultado): ?>
        <?php while($row = mysqli_fetch_assoc($resultado)): ?>
        <tr>
            <td><?= htmlspecialchars($row['IDMembresia']) ?></td>
            <td><?= htmlspecialchars($row['nombre']) ?></td>
            <td><?= htmlspecialchars($row['descripcion']) ?></td>
            <td><?= htmlspecialchars($row['fecha_inicio']) ?></td>
            <td><?= htmlspecialchars($row['fecha_fin']) ?></td>
            <td>
                <a href="index.php?accion=modificarMembresias&id=<?= urlencode($row['IDMembresia']) ?>">Editar</a> | 
                <a href="index.php?accion=eliminarMembresias&id=<?= urlencode($row['IDMembresia']) ?>" onclick="return confirm('¿Eliminar registro?')">Eliminar</a>
            </td>
        </tr>
        <?php endwhile; ?>
    <?php endif; ?>
</table>