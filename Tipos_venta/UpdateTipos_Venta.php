<?php
// Conexión a la base de datos
$conexionBaseDatos = new mysqli('localhost', 'root', '', 'blooming');

if ($conexionBaseDatos->connect_error) {
    die("Conexión fallida: " . $conexionBaseDatos->connect_error);
}

// Verificar que lleguen los datos requeridos por POST
if (isset($_POST['IDTipo_venta']) && isset($_POST['nombre'])) {
    $idTipoVenta = intval($_POST['IDTipo_venta']);
    $nombre = mysqli_real_escape_string($conexionBaseDatos, $_POST['nombre']);

    // Consulta SQL de actualización
    $query = "UPDATE tipos_venta SET nombre = '$nombre' WHERE IDTipo_venta = $idTipoVenta";

    if (mysqli_query($conexionBaseDatos, $query)) {
        echo "<h3>Registro actualizado con éxito.</h3>";
    } else {
        echo "<h3>Error al actualizar el registro: " . mysqli_error($conexionBaseDatos) . "</h3>";
    }
} else {
    echo "<h3>Datos incompletos para actualizar.</h3>";
}

echo "<a href='http://localhost/blooming/?accion=verTipos_Venta'>Volver a la lista de Tipos de Venta</a>";

mysqli_close($conexionBaseDatos);
?>