<?php
// Conexión a la base de datos
$conexionBaseDatos = new mysqli('localhost', 'root', '', 'blooming');

if ($conexionBaseDatos->connect_error) {
    die("Conexión fallida: " . $conexionBaseDatos->connect_error);
}

// Obtener los datos del registro a modificar
$idTipoVenta = isset($_GET['IDTipo_venta']) ? intval($_GET['IDTipo_venta']) : 0;
$nombreActual = "";

if ($idTipoVenta > 0) {
    $query = "SELECT IDTipo_venta, nombre FROM tipos_venta WHERE IDTipo_venta = $idTipoVenta";
    $resultado = mysqli_query($conexionBaseDatos, $query);

    if ($resultado && mysqli_num_rows($resultado) > 0) {
        $datos = mysqli_fetch_assoc($resultado);
        $nombreActual = $datos['nombre'];
    } else {
        echo "<p>El registro solicitado no existe.</p>";
    }
}
?>

<h2>Modificar Tipo de Venta</h2>

<form name="formModificarTipos_Venta" id="formModificarTipos_Venta" action="Tipos_Venta/UpdateTipos_Venta.php" method="POST">
    <!-- Campo oculto para enviar el ID de la categoría a modificar -->
    <input type="hidden" name="IDTipo_venta" value="<?=$idTipoVenta?>">

    <label for="nombre">Nombre:</label><br>
    <input type="text" name="nombre" id="nombre" value="<?=$nombreActual?>" required><br><br>

    <input type="submit" name="btnModificar" id="btnModificar" value="Guardar Cambios">
    <a href="http://localhost/blooming/?accion=verTipos_Venta">Cancelar</a>
</form>

<?php
mysqli_close($conexionBaseDatos);
?>