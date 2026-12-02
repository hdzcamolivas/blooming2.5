<?php
$conexionBaseDatos = new mysqli('localhost', 'root', '', 'blooming');

if (isset($_GET['IDDisenio'])) {
    $idDisenio = $_GET['IDDisenio'];
    $query = "DELETE FROM disenios WHERE IDDisenio = $idDisenio";

    if (mysqli_query($conexionBaseDatos, $query)) {
        // CORRECCIÓN AQUÍ: apuntar a index.php con la acción correcta "verDisenios"
        header("Location: index.php?accion=verDisenios");
        exit();
    } else {
        echo "Error al eliminar: " . mysqli_error($conexionBaseDatos);
    }
}

mysqli_close($conexionBaseDatos);
?>