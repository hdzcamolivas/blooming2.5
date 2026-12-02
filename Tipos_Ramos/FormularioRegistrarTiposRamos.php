<!DOCTYPE html>
<html>
<head>
    <title>Registrar Tipo de Ramo</title>
</head>
<body>
    <h2>Agregar Tipo de Ramo</h2>
    <form action="InsertTiposRamos.php" method="POST">
        <label>Nombre:</label><br>
        <input type="text" name="nombre" required><br>
        <label>Descripción:</label><br>
        <input type="text" name="descripcion" required><br><br>
        <button type="submit">Guardar</button>
    </form>
</body>
</html>