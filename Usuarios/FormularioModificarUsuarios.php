<?php
include 'conexion.php';
$id = $_GET['id'];
$res = mysqli_query($conexion, "SELECT * FROM usuarios WHERE IDUsuario = $id");
$data = mysqli_fetch_assoc($res);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Modificar Usuario</title>
</head>
<body>
    <h2>Editar Usuario</h2>
    <form action="UpdateUsuarios.php" method="POST">
        <input type="hidden" name="IDUsuario" value="<?= $data['IDUsuario'] ?>">
        <label>Nombre de Usuario:</label><br>
        <input type="text" name="nombre_usuario" value="<?= $data['nombre_usuario'] ?>" required><br>
        <label>Contraseña:</label><br>
        <input type="password" name="contrasenia" value="<?= $data['contrasenia'] ?>" required><br><br>
        <button type="submit">Actualizar</button>
    </form>
</body>
</html>