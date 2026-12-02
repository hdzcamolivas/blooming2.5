<h2>Lista de Diseños</h2>
<?php
$conexionBaseDatos = new mysqli('localhost', 'root', '', 'blooming');

if ($conexionBaseDatos->connect_error) {
    die("Conexión fallida: " . $conexionBaseDatos->connect_error);
}

$query = "SELECT IDDisenio, nombre, descripcion, tipo FROM disenios";

if (!$resultadoConsulta = mysqli_query($conexionBaseDatos, $query)) {
    exit(mysqli_error($conexionBaseDatos));
}
  
$listaDisenios = array();

if (mysqli_num_rows($resultadoConsulta) > 0) {
    while ($renglon = mysqli_fetch_assoc($resultadoConsulta)) {
        $listaDisenios[] = array(
            'IDDisenio' => $renglon['IDDisenio'],
            'nombre' => $renglon['nombre'],
            'descripcion' => $renglon['descripcion'],
            'tipo' => $renglon['tipo']
        );
    }
}
mysqli_close($conexionBaseDatos);
?>

<table border="1">
    <thead>
        <tr>
            <th>IDDiseño</th>
            <th>Nombre</th>
            <th>Descripción</th>
            <th>Tipo</th>
            <th>MODIFICAR</th>
            <th>ELIMINAR</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($listaDisenios as $renglon) { ?>
        <tr>
            <td><?=$renglon['IDDisenio']?></td>
            <td><?=$renglon['nombre']?></td>
            <td><?=$renglon['descripcion']?></td>
            <td><?=$renglon['tipo']?></td>
            <td><a href="index.php?accion=modificarDisenios&IDDisenio=<?=$renglon['IDDisenio']?>">MODIFICAR</a></td>
            <td><a href="index.php?accion=eliminarDisenios&IDDisenio=<?=$renglon['IDDisenio']?>">ELIMINAR</a></td>
        </tr>
    <?php } ?>
    </tbody>
</table>