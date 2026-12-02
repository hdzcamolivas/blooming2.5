<h2>Lista de Tipos de Venta</h2>
<?php
$conexionBaseDatos = new mysqli('localhost', 'root', '', 'blooming');

if ($conexionBaseDatos->connect_error) {
    die("Conexión fallida: " . $conexionBaseDatos->connect_error);
}

// Corrección: La tabla es 'tipos_venta' (plural) y la llave es 'IDTipo_venta' (v minúscula)
$query = "SELECT IDTipo_venta, nombre FROM tipos_venta";

if (!$resultadoConsulta = mysqli_query($conexionBaseDatos, $query)) {
    exit(mysqli_error($conexionBaseDatos));
}
  
$listaTiposVenta = array();

if (mysqli_num_rows($resultadoConsulta) > 0) {
    while ($renglon = mysqli_fetch_assoc($resultadoConsulta)) {
        $listaTiposVenta[] = array(
            'IDTipo_venta' => $renglon['IDTipo_venta'],
            'nombre' => $renglon['nombre'],
        );
    }
}
?>

<table border="1" cellpadding="5" cellspacing="0">
    <thead>
        <tr>
            <th>IDTipo_venta</th>
            <th>nombre</th>
            <th>MODIFICAR</th>
            <th>ELIMINAR</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($listaTiposVenta as $renglon) { ?>
            <tr>
                <td><?=$renglon['IDTipo_venta']?></td>
                <td><?=$renglon['nombre']?></td>
                <td><a href="http://localhost/blooming/?accion=modificarTiposVenta&IDTipo_venta=<?=$renglon['IDTipo_venta']?>">MODIFICAR</a></td>
                <td><a href="http://localhost/blooming/?accion=eliminarTiposVenta&IDTipo_venta=<?=$renglon['IDTipo_venta']?>">ELIMINAR</a></td>
            </tr>
        <?php } ?>  
    </tbody>
</table>