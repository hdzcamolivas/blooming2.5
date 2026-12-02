<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Membresía</title>
</head>
<body>
    <h2>Agregar Membresía</h2>
    <!-- Se agrega la subcarpeta Membresias/ al action -->
    <form action="Membresias/InsertMembresias.php" method="POST">
        <label>Nombre:</label><br>
        <input type="text" name="nombre" required><br>
        <label>Descripción:</label><br>
        <input type="text" name="descripcion" required><br>
        <label>Fecha Inicio:</label><br>
        <input type="date" name="fecha_inicio" required><br>
        <label>Fecha Fin:</label><br>
        <input type="date" name="fecha_fin" required><br><br>
        <button type="submit">Guardar</button>
        <a href="index.php?accion=verMembresias">Cancelar</a>
    </form>
</body>
</html>