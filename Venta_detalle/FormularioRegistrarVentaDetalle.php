<!DOCTYPE html>
<html>
<head>
    <title>Registrar Detalle de Venta</title>
</head>
<body>
    <h2>Agregar Detalle de Venta</h2>
    <form action="InsertVentaDetalle.php" method="POST">
        <label>ID Venta:</label><br>
        <input type="number" name="IDVenta" required><br>
        <label>ID Producto:</label><br>
        <input type="number" name="IDProducto" required><br>
        <label>Cantidad:</label><br>
        <input type="number" name="cantidad" required><br>
        <label>Precio Unitario:</label><br>
        <input type="number" step="0.01" name="precio_unitario" required><br>
        <label>Descuento:</label><br>
        <input type="number" step="0.01" name="descuento" required><br>
        <label>Importe:</label><br>
        <input type="number" step="0.01" name="importe" required><br><br>
        <button type="submit">Guardar</button>
    </form>
</body>
</html>