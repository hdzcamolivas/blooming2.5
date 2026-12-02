<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Color</title>
</head>
<body>
    <h2>Agregar Color</h2>
    <!-- Se agrega 'Colores/' a la ruta del action -->
    <form action="Colores/InsertColores.php" method="POST">
        <label>Nombre:</label><br>
        <input type="text" name="nombre" required><br><br>
        
        <button type="submit">Guardar</button>
        <!-- Se redirige a través de index.php para mantener la estructura de la página -->
        <a href="index.php?accion=verColores">Volver</a>
    </form>
</body>
</html>