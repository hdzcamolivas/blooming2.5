<?php
include 'conexion.php';
$id = $_GET['id'];
$res = mysqli_query($conexion, "SELECT * FROM tipos_ramos WHERE IDTipoRamo = $id");
$data = mysqli_fetch_assoc($res);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Modificar Tipo de Ramo</title>
</head>
<body>
    <h2>Editar Tipo de Ramo</h2>
    <form action="UpdateTiposRamos.php" method="POST">
        <input type="hidden" name="IDTipoRamo" value="<?= $data['IDTipoRamo'] ?>">
        <label>Nombre:</label><br>
        <input type="text" name="nombre" value="<?= $data['nombre'] ?>" required><br>
        <label>Descripción:</label><br>
        <input type="text" name="descripcion" value="<?= $data['descripcion'] ?>" required><br><br>
        <button type="submit">Actualizar</button>
    </form>
</body>
</html>