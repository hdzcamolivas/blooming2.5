<h2>Formulario Registrar Tipos_venta<h/2>
<!-- Creae un formulario para enviar informacion -->
<!-- a la base de datos-->
<!-- Requisitos
    1.- Nombre del Formulario
    2.- Identificador de Formulario
    3.- Accion, el archivo PHP que ejecuta el INSERT
    4.- Metodo,  la forma de enviar la informacion, visible o invisible
    5.- Etiquetas para informar al ususario que se va a capturar
	6.- Cajas de texto, para capturar informacion
	7.- Boton de envio de datos
 -->

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Tipos de Venta</title>
</head>
<body>

    <h2>Formulario Registrar Tipos_venta</h2>

    <!-- Se especifica la ruta completa desde la raíz -->
    <form name="formRegistrarTipos_Venta" id="formRegistrarTipos_Venta" action="Tipos_Venta/InsertTipos_Venta.php" method="POST">
        Nombre:<br>
        <input type="text" name="nombre" id="nombre" required><br><br>

        <input type="submit" name="btnRegistrar" id="btnRegistrar" value="Registrar">
    </form>

</body>
</html>