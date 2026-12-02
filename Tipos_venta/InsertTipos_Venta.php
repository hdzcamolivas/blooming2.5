<?php
// Conexión a la base de datos
$conexionBaseDatos = new mysqli('localhost', 'root', '', 'blooming');

if ($conexionBaseDatos->connect_error) {
    die("Conexión fallida: " . $conexionBaseDatos->connect_error);
}

// Comprobar que se reciben los datos por POST
if (isset($_POST['nombre']) && !empty($_POST['nombre'])) {
    $nombre = $_POST['nombre'];

    // Inserción en la tabla 'tipos_venta'
    $query = "INSERT INTO tipos_venta (nombre) VALUES ('$nombre')";

    if (mysqli_query($conexionBaseDatos, $query)) {
        echo "Registro guardado exitosamente.<br><br>";
        // Redirección pasando por el index.php
        echo "<a href='http://localhost/blooming/?accion=verTipos_Venta'>Ver Lista de Tipos de Venta</a>";
    } else {
        echo "Error al guardar el registro: " . mysqli_error($conexionBaseDatos);
    }
} else {
    echo "Por favor ingrese un nombre válido.";
}

mysqli_close($conexionBaseDatos);
?>