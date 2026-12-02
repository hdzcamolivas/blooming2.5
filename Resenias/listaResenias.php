<?php
include 'conexion.php';
$query = "SELECT * FROM resenias";
$resultado = mysqli_query($conexion, $query);
?>
<h2>Lista de Reseñas</h2>
<a href="FormularioRegistrarResenias.php">Agregar Nueva Reseña</a>
<table border="1">
    <tr>
        <th>ID</th>
        <th>Comentario</th>
        <th>Fecha</th>
        <th>Acciones</th>
    </tr>
    <?php while($row = mysqli_fetch_assoc($resultado)): ?>
    <tr>
        <td><?= $row['IDResenia'] ?></td>
        <td><?= $row['comentario'] ?></td>
        <td><?= $row['fecha'] ?></td>
        <td>
            <a href="FormularioModificarResenias.php?id=<?= $row['IDResenia'] ?>">Editar</a> | 
            <a href="DeleteResenias.php?id=<?= $row['IDResenia'] ?>" onclick="return confirm('¿Eliminar registro?')">Eliminar</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>