<!DOCTYPE html>
<html>
<head>
    <title>Registrar Reseña</title>
</head>
<body>
    <h2>Agregar Reseña</h2>
    <form action="InsertResenias.php" method="POST">
        <label>Comentario:</label><br>
        <textarea name="comentario" required></textarea><br>
        <label>Fecha:</label><br>
        <input type="date" name="fecha" required><br><br>
        <button type="submit">Guardar</button>
    </form>
</body>
</html>