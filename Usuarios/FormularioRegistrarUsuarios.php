<!DOCTYPE html>
<html>
<head>
    <title>Registrar Usuario</title>
</head>
<body>
    <h2>Agregar Usuario</h2>
    <form action="InsertUsuarios.php" method="POST">
        <label>Nombre de Usuario:</label><br>
        <input type="text" name="nombre_usuario" required><br>
        <label>Contraseña:</label><br>
        <input type="password" name="contrasenia" required><br><br>
        <button type="submit">Guardar</button>
    </form>
</body>
</html>