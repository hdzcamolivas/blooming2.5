<?php
include 'conexion.php';
$id = $_GET['id'];
$res = mysqli_query($conexion, "SELECT * FROM resenias WHERE IDResenia = $id");
$data = mysqli_fetch_assoc($res);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Modificar Reseña</title>
</head>
<body>
    <h2>Editar Reseña</h2>
    <form action="UpdateResenias.php" method="POST">
        <input type="hidden" name="IDResenia" value="<?= $data['IDResenia'] ?>">
        <label>Comentario:</label><br>
        <textarea name="comentario" required><?= $data['comentario'] ?></textarea><br>
        <label>Fecha:</label><br>
        <input type="date" name="fecha" value="<?= $data['fecha'] ?>" required><br><br>
        <button type="submit">Actualizar</button>
    </form>
</body>
</html>