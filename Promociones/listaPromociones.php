<?php
$conn = isset($conexion) ? $conexion : (isset($conexionBaseDatos) ? $conexionBaseDatos : null);

if (!$conn) {
    $conn = new mysqli('localhost', 'root', '', 'blooming');
}

$query = "SELECT IDPromocion, descripcion, descuento, fecha_inicio, fecha_fin FROM promociones";
$resultadoConsulta = mysqli_query($conn, $query);

$listaPromociones = array();
if ($resultadoConsulta && mysqli_num_rows($resultadoConsulta) > 0) {
    while ($renglon = mysqli_fetch_assoc($resultadoConsulta)) {
        $listaPromociones[] = $renglon;
    }
}
?>

<h2>Lista de Promociones</h2>
<a href="index.php?accion=verFormularioPromociones">Agregar Nueva Promoción</a><br><br>

<table border="1" cellpadding="8" cellspacing="0">
    <tr> 
        <th>IDPromocion</th>
        <th>Descripción</th>
        <th>Descuento</th>
        <th>Fecha Inicio</th>
        <th>Fecha Fin</th>
        <th colspan="2">Acciones</th>
    </tr>
    <?php foreach($listaPromociones as $renglon): ?>
    <tr>
        <td><?= htmlspecialchars($renglon['IDPromocion']) ?></td>
        <td><?= htmlspecialchars($renglon['descripcion']) ?></td>
        <td><?= htmlspecialchars($renglon['descuento']) ?></td>
        <td><?= htmlspecialchars($renglon['fecha_inicio']) ?></td>
        <td><?= htmlspecialchars($renglon['fecha_fin']) ?></td>
        <td><a href="index.php?accion=modificarPromociones&id=<?= urlencode($renglon['IDPromocion']) ?>">MODIFICAR</a></td>
        <td><a href="index.php?accion=eliminarPromociones&id=<?= urlencode($renglon['IDPromocion']) ?>" onclick="return confirm('¿Confirma eliminar esta promoción?')">ELIMINAR</a></td>
    </tr>
    <?php endforeach; ?>
</table>