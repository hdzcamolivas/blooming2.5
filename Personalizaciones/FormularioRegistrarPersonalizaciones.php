<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Personalización</title>
</head>
<body>
    <h2>Agregar Personalización</h2>
    <form action="Personalizaciones/InsertPersonalizaciones.php" method="POST">
        <label>Descripción:</label><br>
        <textarea name="descripcion" rows="4" cols="50" required></textarea><br><br>
        
        <label>Costo ($):</label><br>
        <input type="number" step="0.01" name="costo" required><br><br>
        
        <button type="submit">Guardar</button>
        <a href="index.php?accion=verPersonalizaciones">Volver</a>
    </form>
</body>
</html>