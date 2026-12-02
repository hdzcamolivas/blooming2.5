<?php
include 'conexion.php';
$query = "SELECT * FROM usuarios";
$resultado = mysqli_query($conexion, $query);
?>
<h2>Lista de Usuarios</h2>
<a href="FormularioRegistrarUsuarios.php">Agregar Nuevo Usuario</a>
<table border="1">
    <tr>
        <th>ID</th>
        <th>Nombre de Usuario</th>
        <th>Contraseña</th>
        <th>Acciones</th>
    </tr>
    <?php while($row = mysqli_fetch_assoc($resultado)): ?>
    <tr>
        <td><?= $row['IDUsuario'] ?></td>
        <td><?= $row['nombre_usuario'] ?></td>
        <td><?= $row['contrasenia'] ?></td>
        <td>
            <a href="FormularioModificarUsuarios.php?id=<?= $row['IDUsuario'] ?>">Editar</a> | 
            <a href="DeleteUsuarios.php?id=<?= $row['IDUsuario'] ?>" onclick="return confirm('¿Eliminar registro?')">Eliminar</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>