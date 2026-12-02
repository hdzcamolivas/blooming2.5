<?php
$conexionBaseDatos = new mysqli('localhost', 'root', '', 'blooming');

if ($conexionBaseDatos->connect_error) {
    die("Conexión fallida: " . $conexionBaseDatos->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['txtnombre'];
    $descripcion = $_POST['txtdescripcion'];
    $tipo = $_POST['txttipo'];

    $query = "INSERT INTO disenios (nombre, descripcion, tipo) VALUES ('$nombre', '$descripcion', '$tipo')";

    if (mysqli_query($conexionBaseDatos, $query)) {
        header("Location: ../index.php?accion=listaDisenios");
        exit();
    } else {
        echo "Error al registrar el diseño: " . mysqli_error($conexionBaseDatos);
    }
}

mysqli_close($conexionBaseDatos);
?>