<?php
// Conexión a la base de datos
$conexionBaseDatos = new mysqli('localhost', 'root', '', 'blooming');

if ($conexionBaseDatos->connect_error) {
    die("Conexión fallida: " . $conexionBaseDatos->connect_error);
}

// Verificar si se recibió el ID por GET
if (isset($_GET['IDTipo_venta']) && !empty($_GET['IDTipo_venta'])) {
    $idTipoVenta = intval($_GET['IDTipo_venta']);

    // Consulta SQL para eliminar utilizando la llave primaria exacta de la BD
    $query = "DELETE FROM tipos_venta WHERE IDTipo_venta = $idTipoVenta";

    if (mysqli_query($conexionBaseDatos, $query)) {
        echo "<h3>Registro eliminado exitosamente.</h3>";
    } else {
        echo "<h3>Error al eliminar el registro: " . mysqli_error($conexionBaseDatos) . "</h3>";
    }
} else {
    echo "<h3>No se proporcionó un ID válido para eliminar.</h3>";
}

echo "<a href='http://localhost/blooming/?accion=verTipos_Venta'>Volver a la lista de Tipos de Venta</a>";

mysqli_close($conexionBaseDatos);
?>