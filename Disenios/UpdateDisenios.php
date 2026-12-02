<?php
$conexionBaseDatos = new mysqli('localhost', 'root', '', 'blooming');

if ($conexionBaseDatos->connect_error) {
    die("Conexión fallida: " . $conexionBaseDatos->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $idDisenio = $_POST['txtIDDisenio'];
    $nombre = $_POST['txtnombre'];
    $descripcion = $_POST['txtdescripcion'];
    $tipo = $_POST['txttipo'];

    $query = "UPDATE disenios SET nombre='$nombre', descripcion='$descripcion', tipo='$tipo' WHERE IDDisenio=$idDisenio";

    if (mysqli_query($conexionBaseDatos, $query)) {
        header("Location: ../index.php?accion=listaDisenios");
        exit();
    } else {
        echo "Error al actualizar: " . mysqli_error($conexionBaseDatos);
    }
}

mysqli_close($conexionBaseDatos);
?>