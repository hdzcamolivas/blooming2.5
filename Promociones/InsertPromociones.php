<?php
include '../conexion.php';

$conn = isset($conexion) ? $conexion : (isset($conexionBaseDatos) ? $conexionBaseDatos : null);

if (!$conn) {
    $conn = new mysqli('localhost', 'root', '', 'blooming');
}

$txtdescripcion  = isset($_POST['txtdescripcion']) ? trim($_POST['txtdescripcion']) : '';
$txtdescuento    = isset($_POST['txtdescuento']) ? trim($_POST['txtdescuento']) : '';
$txtfecha_inicio = isset($_POST['txtfecha_inicio']) ? trim($_POST['txtfecha_inicio']) : '';
$txtfecha_fin    = isset($_POST['txtfecha_fin']) ? trim($_POST['txtfecha_fin']) : '';

$resultadoSentencia = false;

if (!empty($txtdescripcion) && $conn) {
    $descSegura = $conn->real_escape_string($txtdescripcion);
    $descutoSeguro = $conn->real_escape_string($txtdescuento);
    $fiSegura = $conn->real_escape_string($txtfecha_inicio);
    $ffSegura = $conn->real_escape_string($txtfecha_fin);

    $query = "INSERT INTO promociones (descripcion, descuento, fecha_inicio, fecha_fin) 
              VALUES ('$descSegura', '$descutoSeguro', '$fiSegura', '$ffSegura')";

    $resultadoSentencia = mysqli_query($conn, $query);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado del Registro</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { display: flex; justify-content: center; align-items: center; min-height: 100vh; background-color: #f0f4f8; }
        .card { background-color: #ffffff; padding: 40px 30px; border-radius: 16px; box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05); text-align: center; max-width: 400px; width: 90%; }
        .icon-box { width: 80px; height: 80px; border-radius: 50%; display: flex; justify-content: center; align-items: center; font-size: 40px; margin: 0 auto 24px auto; }
        .success .icon-box { background-color: #e6f7ed; color: #22c55e; }
        .success .btn { background-color: #22c55e; }
        .error .icon-box { background-color: #fef2f2; color: #ef4444; }
        .error .btn { background-color: #ef4444; }
        h1 { color: #1e293b; font-size: 24px; margin-bottom: 12px; font-weight: 600; }
        p { color: #64748b; font-size: 15px; line-height: 1.5; margin-bottom: 30px; }
        .error-debug { background-color: #f8fafc; border: 1px solid #e2e8f0; padding: 10px; border-radius: 6px; font-family: monospace; font-size: 12px; color: #64748b; margin-bottom: 20px; text-align: left; }
        .btn { display: inline-block; width: 100%; padding: 14px; color: white; border: none; border-radius: 8px; font-size: 16px; font-weight: 600; cursor: pointer; text-decoration: none; }
    </style>
</head>
<body>

<?php if ($resultadoSentencia): ?>
    <div class="card success">
        <div class="icon-box">✓</div>
        <h1>Promoción registrada</h1>
        <p>La nueva promoción se ha guardado correctamente.</p>
        <a href="../index.php?accion=verPromociones" class="btn">Lista Promociones</a>
    </div>
<?php else: ?>
    <div class="card error">
        <div class="icon-box">✕</div>
        <h1>Hubo un error</h1>
        <p>No se pudo registrar la promoción. Revisa los datos.</p>
        <div class="error-debug">
            <strong>Error del sistema:</strong> <?php echo $conn ? $conn->error : 'Sin conexión'; ?>
        </div>
        <a href="../index.php?accion=verPromociones" class="btn">Volver a la lista</a>
    </div>
<?php endif; ?>

</body>
</html>