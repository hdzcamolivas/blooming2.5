<?php
include 'conexion.php';
$query = "SELECT * FROM venta_detalle";
$resultado = mysqli_query($conexion, $query);
?>
<h2>Lista de Detalles de Venta</h2>
<a href="FormularioRegistrarVentaDetalle.php">Agregar Nuevo Detalle</a>
<table border="1">
    <tr>
        <th>ID Detalle</th>
        <th>ID Venta</th>
        <th>ID Producto</th>
        <th>Cantidad</th>
        <th>Precio Unitario</th>
        <th>Descuento</th>
        <th>Importe</th>
        <th>Acciones</th>
    </tr>
    <?php while($row = mysqli_fetch_assoc($resultado)): ?>
    <tr>
        <td><?= $row['IDVenta_detalle'] ?></td>
        <td><?= $row['IDVenta'] ?></td>
        <td><?= $row['IDProducto'] ?></td>
        <td><?= $row['cantidad'] ?></td>
        <td><?= $row['precio_unitario'] ?></td>
        <td><?= $row['descuento'] ?></td>
        <td><?= $row['importe'] ?></td>
        <td>
            <a href="FormularioModificarVentaDetalle.php?id=<?= $row['IDVenta_detalle'] ?>">Editar</a> | 
            <a href="DeleteVentaDetalle.php?id=<?= $row['IDVenta_detalle'] ?>" onclick="return confirm('¿Eliminar registro?')">Eliminar</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>