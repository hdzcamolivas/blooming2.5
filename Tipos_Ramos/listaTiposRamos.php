<?php
include 'conexion.php';
$query = "SELECT * FROM tipos_ramos";
$resultado = mysqli_query($conexion, $query);
?>
<h2>Lista de Tipos de Ramos</h2>
<a href="FormularioRegistrarTiposRamos.php">Agregar Nuevo Tipo de Ramo</a>
<table border="1">
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Descripción</th>
        <th>Acciones</th>
    </tr>
    <?php while($row = mysqli_fetch_assoc($resultado)): ?>
    <tr>
        <td><?= $row['IDTipoRamo'] ?></td>
        <td><?= $row['nombre'] ?></td>
        <td><?= $row['descripcion'] ?></td>
        <td>
            <a href="FormularioModificarTiposRamos.php?id=<?= $row['IDTipoRamo'] ?>">Editar</a> | 
            <a href="DeleteTiposRamos.php?id=<?= $row['IDTipoRamo'] ?>" onclick="return confirm('¿Eliminar registro?')">Eliminar</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>